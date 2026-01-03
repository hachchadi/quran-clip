import { FFmpeg } from '@ffmpeg/ffmpeg';
import { fetchFile, toBlobURL } from '@ffmpeg/util';

window.FFmpeg = FFmpeg;
window.fetchFile = fetchFile;
window.toBlobURL = toBlobURL;

// QuranVideoProcessor.js

class QuranVideoProcessor {
    constructor() {
        this.ffmpeg = null;
        this.loaded = false;
        this.fontName = null;
    }

    async load(fontName, fontUrl) {
        if (this.ffmpeg && this.loaded && this.fontName === fontName) return;
        
        console.log('QuranVideoProcessor: Loading engine & font:', fontName);
        
        if (!this.ffmpeg) {
            this.ffmpeg = new window.FFmpeg();
            
            // Log handler
            this.ffmpeg.on('log', ({ message }) => {
                console.log('[FFmpeg]:', message);
            });

            this.ffmpeg.on('progress', ({ progress, time }) => {
                window.dispatchEvent(new CustomEvent('ffmpeg-progress-update', { 
                    detail: { progress: Math.round(progress * 100) } 
                }));
            });

            // Load core
            const baseURL = 'https://unpkg.com/@ffmpeg/core@0.12.10/dist/esm';
            await this.ffmpeg.load({
                coreURL: await window.toBlobURL(`${baseURL}/ffmpeg-core.js`, 'text/javascript'),
                wasmURL: await window.toBlobURL(`${baseURL}/ffmpeg-core.wasm`, 'application/wasm'),
            });
        }

        // Load Font
        try {
            if (fontName && fontUrl) {
                this.fontName = fontName;
                console.log(`QuranVideoProcessor: Loading font ${fontName} from ${fontUrl}`);
                const font = new FontFace(fontName, `url(${fontUrl})`);
                await font.load();
                document.fonts.add(font);
            }
        } catch (e) {
            console.error('QuranVideoProcessor: Font load failed', e);
        }

        this.loaded = true;
        console.log('QuranVideoProcessor: Ready');
    }

    async start(data) {
        const { videoId, audioSegments, backgroundUrl, componentId, aspectRatio = '16:9', fontName, fontUrl, ambientUrl, ambientVolume = 0.3 } = data;
        
        if (!this.loaded || (fontName && this.fontName !== fontName)) {
            await this.load(fontName, fontUrl);
        }

        try {
            window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { detail: { text: 'جاري تحميل الملفات...', prog: 5 } }));

            // 0. Configuration for Aspect Ratio
            let width = 1280;
            let height = 720;
            let scaleCropFilter = ''; 

            switch (aspectRatio) {
                case '9:16':
                    width = 540;
                    height = 960;
                    scaleCropFilter = `scale=540:960:force_original_aspect_ratio=increase,crop=540:960`;
                    break;
                case '1:1':
                    width = 720;
                    height = 720;
                    scaleCropFilter = `scale=720:720:force_original_aspect_ratio=increase,crop=720:720`;
                    break;
                case '4:5':
                    width = 720;
                    height = 900;
                    scaleCropFilter = `scale=720:900:force_original_aspect_ratio=increase,crop=720:900`;
                    break;
                case '16:9':
                default:
                    width = 1280;
                    height = 720;
                    scaleCropFilter = `scale=1280:720:force_original_aspect_ratio=increase,crop=1280:720`;
                    break;
            }

            // 1. Load Background Video
            const bgName = 'background.mp4';
            await this.ffmpeg.writeFile(bgName, await window.fetchFile(backgroundUrl));

            // Load Ambient Sound if any
            let hasAmbient = false;
            if (ambientUrl) {
                await this.ffmpeg.writeFile('ambient.mp3', await window.fetchFile(ambientUrl));
                hasAmbient = true;
            }

            // 2. Process Audio & Segments
            let concatList = '';
            let segmentTimes = []; 
            let currentTime = 0;

            window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { detail: { text: 'جاري دمج الصوتيات...', prog: 20 } }));

            for (let i = 0; i < audioSegments.length; i++) {
                const seg = audioSegments[i];
                const segName = `seg_${i}.mp3`;
                
                const buffer = await (await fetch(seg.url)).arrayBuffer();
                const duration = await this.getAudioDuration(buffer);
                
                await this.ffmpeg.writeFile(segName, new Uint8Array(buffer));
                concatList += `file '${segName}'\n`;

                segmentTimes.push({
                    start: currentTime,
                    end: currentTime + duration,
                    text: seg.text,
                    number: seg.number
                });

                currentTime += duration;
                
                const percent = 20 + Math.round((i / audioSegments.length) * 20);
                window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { detail: { text: `جاري معالجة الآية ${i+1}...`, prog: percent } }));
            }

            await this.ffmpeg.writeFile('concat_list.txt', concatList);
            await this.ffmpeg.exec(['-f', 'concat', '-safe', '0', '-i', 'concat_list.txt', '-c', 'copy', 'full_audio.mp3']);
            
            const totalDuration = currentTime; 

            window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { detail: { text: 'جاري إنشاء النصوص...', prog: 50 } }));

            // 3. Generate Text Overlays (Images)
            let filterStringParts = [];
            let currentBgLabel = '0:v';

            if (scaleCropFilter) {
                filterStringParts.push(`[0:v]${scaleCropFilter}[bg_prepared]`);
                currentBgLabel = 'bg_prepared';
            }

            // filterStringParts.push(`[${currentBgLabel}]drawbox=y=0:color=black@0.4:width=iw:height=ih:t=fill[bg_darkened]`);
            filterStringParts.push(`
                [${currentBgLabel}]split[base][mask];
                [mask]geq=lum='p(X,Y)':cb='128':cr='128',
                format=rgba,
                colorchannelmixer=aa=0.4,
                geq=lum='if(between(Y,H*0.2,H*0.8),lum(X,Y),lum(X,Y)*0.6)'[alpha];
                [base][alpha]alphamerge,format=yuva420p[bg_darkened]`
            );
            currentBgLabel = 'bg_darkened';
            
            for (let i = 0; i < segmentTimes.length; i++) {
                const seg = segmentTimes[i];
                if (!seg.text) continue;

                const pngName = `text_${i}.png`;
                const progressPercent = 50 + Math.round((i / segmentTimes.length) * 20);
                window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { 
                    detail: { text: `جاري إنشاء نص الآية ${i+1} من ${segmentTimes.length}...`, prog: progressPercent } 
                }));
                
                console.log(`QuranVideoProcessor: Generating PNG for ayah ${i+1}/${segmentTimes.length}: ${seg.text.substring(0, 20)}...`);
                const pngBuffer = await this.renderTextToPng(seg.text, width, height);
                console.log(`QuranVideoProcessor: Writing ${pngName} to FFmpeg FS (${pngBuffer.length} bytes)`);
                await this.ffmpeg.writeFile(pngName, pngBuffer);
                
                const fadeIn = `fade=t=in:st=${seg.start}:d=0.5:alpha=1`;
                const fadeOut = `fade=t=out:st=${seg.end - 0.5}:d=0.5:alpha=1`;
                // Prepare label for the image input (input index will be 2 or 3 depending on ambient)
                // We'll use a safer approach: [input_index:v]
            }

            let lastLabel = currentBgLabel;
            let overlayIndex = 0;
            let inputCounter = 2 + (hasAmbient ? 1 : 0); // 0:v, 1:a, (2:a ambient), so images start at 2 or 3

            for (let i = 0; i < segmentTimes.length; i++) {
                const seg = segmentTimes[i];
                if (!seg.text) continue;
                
                const nextLabel = `v_out_${i}`;
                const inputLabel = (overlayIndex === 0) ? `[${currentBgLabel}]` : `[${lastLabel}]`; 
                const fadeIn = `fade=t=in:st=${seg.start}:d=0.5:alpha=1`;
                const fadeOut = `fade=t=out:st=${seg.end - 0.5}:d=0.5:alpha=1`;

                // Looping the single-frame image so it's available at any timestamp during the video
                filterStringParts.push(`[${inputCounter}:v]loop=loop=-1:size=1:start=0,format=rgba,${fadeIn},${fadeOut}[txt${i}]`);
                filterStringParts.push(`${inputLabel}[txt${i}]overlay=(W-w)/2:(H-h)/2:enable='between(t,${seg.start},${seg.end})'[${nextLabel}]`);
                
                lastLabel = nextLabel;
                overlayIndex++;
                inputCounter++;
            }
            
            let filterComplex = filterStringParts.join(';');
            if (overlayIndex === 0 && !scaleCropFilter) {
                filterComplex = ''; 
            }

            let finalAudioLabel = '1:a';
            if (hasAmbient) {
                const ambientVolumeAdjust = ambientVolume || 0.3;
                const audioFilter = `[1:a]volume=1.0[v1];[2:a]volume=${ambientVolumeAdjust}[v2];[v1][v2]amix=inputs=2:duration=first:dropout_transition=2[a_mixed]`;
                filterComplex = filterComplex ? `${filterComplex};${audioFilter}` : audioFilter;
                finalAudioLabel = 'a_mixed';
            }

             const args = [
                 '-stream_loop', '-1', '-i', bgName,
                 '-i', 'full_audio.mp3',
             ];

             if (hasAmbient) {
                 args.push('-stream_loop', '-1', '-i', 'ambient.mp3');
             }

             // Add all text PNGs as inputs
             for (let i = 0; i < segmentTimes.length; i++) {
                 if (segmentTimes[i].text) {
                     args.push('-i', `text_${i}.png`);
                 }
             }
             
             window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { 
                 detail: { text: 'جاري تشفير الفيديو النهائي (هذا قد يستغرق دقيقة أو أكثر)...', prog: 80 } 
             }));

             if (filterComplex) {
                 args.push('-filter_complex', filterComplex);
                 args.push('-map', `[${lastLabel}]`);
             } else {
                 args.push('-map', '0:v');
             }

             args.push('-map', hasAmbient ? `[${finalAudioLabel}]` : '1:a'); 
             args.push('-t', totalDuration.toFixed(2));
             args.push('-c:v', 'libx264', '-preset', 'ultrafast', '-crf', '20'); 
             args.push('-c:a', 'aac', '-b:a', '192k');
             args.push('output.mp4');

             await this.ffmpeg.exec(args);
             
             const dataOut = await this.ffmpeg.readFile('output.mp4');
             return new File([dataOut.buffer], 'generated_video.mp4', { type: 'video/mp4' });

        } catch (e) {
            console.error(e);
            throw e;
        }
    }

    async generatePreview(data) {
        const { backgroundUrl, verseText, aspectRatio = '16:9', fontName, fontUrl } = data;
        await this.load(fontName, fontUrl);

        return new Promise((resolve, reject) => {
            const video = document.createElement('video');
            video.crossOrigin = 'anonymous';
            video.src = backgroundUrl;
            video.muted = true;
            
            video.onloadeddata = () => { video.currentTime = 1; };

            video.onseeked = async () => {
                let width = 1280;
                let height = 720;
                switch (aspectRatio) {
                    case '9:16': width = 720; height = 1280; break;
                    case '1:1': width = 1080; height = 1080; break;
                    case '4:5': width = 1080; height = 1350; break;
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');

                const vWidth = video.videoWidth;
                const vHeight = video.videoHeight;
                const vRatio = vWidth / vHeight;
                const tRatio = width / height;

                let sw, sh, sx, sy;
                if (vRatio > tRatio) {
                    sh = vHeight; sw = vHeight * tRatio; sx = (vWidth - sw) / 2; sy = 0;
                } else {
                    sw = vWidth; sh = vWidth / tRatio; sx = 0; sy = (vHeight - sh) / 2;
                }

                ctx.drawImage(video, sx, sy, sw, sh, 0, 0, width, height);

                ctx.fillStyle = 'rgba(0,0,0,0.4)';
                ctx.fillRect(0, 0, width, height);

                const fontSize = Math.round(width / 20);
                ctx.font = `bold ${fontSize}px "${this.fontName}", "Arial", sans-serif`;
                ctx.fillStyle = 'white';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.shadowColor = 'rgba(0,0,0,0.8)';
                ctx.shadowBlur = 10;
                ctx.lineWidth = 4;
                ctx.strokeStyle = 'black';

                const maxWidth = Math.round(width * 0.85);
                const lines = this.wrapText(ctx, verseText, maxWidth);
                const startY = (height - (lines.length * fontSize * 1.5)) / 2;

                lines.forEach((line, index) => {
                    const y = startY + (index * fontSize * 1.5) + (fontSize / 2);
                    ctx.strokeText(line, width / 2, y);
                    ctx.fillText(line, width / 2, y);
                });

                resolve(canvas.toDataURL('image/jpeg', 0.8));
            };

            video.onerror = (e) => reject(e);
            video.load();
        });
    }

    async getAudioDuration(buffer) {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const audioBuffer = await audioContext.decodeAudioData(buffer.slice(0)); 
        return audioBuffer.duration;
    }

    async renderTextToPng(text, width = 1280, height = 720) {
        const canvas = document.createElement('canvas');
        canvas.width = width; 
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        const fontSize = Math.round(width / 20);
        ctx.font = `bold ${fontSize}px "${this.fontName}", "Arial", sans-serif`;
        ctx.fillStyle = 'white';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.shadowColor = 'rgba(0,0,0,0.8)';
        ctx.shadowBlur = 10;
        ctx.lineWidth = 4;
        ctx.strokeStyle = 'black';
        
        const maxWidth = Math.round(width * 0.85);
        const lines = this.wrapText(ctx, text, maxWidth);
        
        const startY = (canvas.height - (lines.length * fontSize * 1.5)) / 2;
        
        lines.forEach((line, i) => {
            const y = startY + (i * fontSize * 1.5) + (fontSize * 0.75);
            ctx.strokeText(line, canvas.width / 2, y);
            ctx.fillText(line, canvas.width / 2, y);
        });

        console.log(`QuranVideoProcessor: Canvas rendered for "${text.substring(0, 20)}...", converting to blob...`);

        return new Promise(resolve => {
            canvas.toBlob(blob => {
                 const reader = new FileReader();
                 reader.onload = () => resolve(new Uint8Array(reader.result));
                 reader.readAsArrayBuffer(blob);
            }, 'image/png');
        });
    }

    wrapText(ctx, text, maxWidth) {
        // Handle explicit newlines first
        const rawLines = text.split('\n');
        let finalLines = [];
        
        rawLines.forEach(rawLine => {
            const words = rawLine.split(' ');
            if (words.length === 0 || (words.length === 1 && words[0] === "")) {
                return;
            }
            
            let currentLine = words[0];
            for (let i = 1; i < words.length; i++) {
                const word = words[i];
                const testLine = currentLine + " " + word;
                const metrics = ctx.measureText(testLine);
                const testWidth = metrics.width;
                
                if (testWidth < maxWidth) {
                    currentLine = testLine;
                } else {
                    finalLines.push(currentLine);
                    currentLine = word;
                }
            }
            if (currentLine) finalLines.push(currentLine);
        });
        
        return finalLines;
    }
}

// Attach to window
window.QuranVideoProcessor = new QuranVideoProcessor();

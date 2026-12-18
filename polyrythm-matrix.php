<?php require __DIR__ . '/header.php'; ?>


<div class="card mt-1">
    <div class="m-3">
        <h2 class="mb-3 text-center">Polyrhythm Matrix</h2>

        <p>Think about the number of Pulse A as the main pulse in the given Tempo.<br>
            The number of Pulse B will be played in the same time as the pulse(s) of A.<br>
            The number of Loops just repeats the whole thing. <br>
            <br>
            This let's you create any Polyrhythm and the tempo will never change - which is actually the great thing about it!
            <br><br>
            Go ahead and have fun! ...den text noch besser machen
            <br><br>
            By the way: What is a 
            <a
                href="#demo"
                data-bs-toggle="collapse">
                Polyrhythm Matrix
            </a>
            ?
            <div id="demo" class="collapse">
                <!-- <h2>Polyrhythm Matrix</h2> -->
                <p>Imagine a table like shown below...contains essentially every note value and every polyrthythm 
                    Can you play along? :) ...den text noch besser machen
                </p>            
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th></th>
                        <th>1</th>
                        <th>2</th>
                        <th>3</th>
                        <th>4</th>
                        <th>5</th>
                        <th>6</th>
                        <th>7</th>
                        <th>8</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><b>1</b></td>
                        <td>1 / 1</td>
                        <td>1 / 2</td>
                        <td>1 / 3</td>
                        <td>1 / 4</td>
                        <td>1 / 5</td>
                        <td>1 / 6</td>
                        <td>1 / 7</td>
                        <td>1 / 8</td>
                    </tr>
                    <tr>
                        <td><b>2</b></td>
                        <td>2 / 1</td>
                        <td>2 / 2</td>
                        <td class="text-primary"><b>2 / 3</b></td>
                        <td>2 / 4</td>
                        <td class="text-primary"><b>2 / 5</b></td>
                        <td>2 / 6</td>
                        <td class="text-primary"><b>2 / 7</b></td>
                        <td>2 / 8</td>
                    </tr>
                    <tr>
                        <td><b>3</b></td>
                        <td>3 / 1</td>
                        <td>3 / 2</td>
                        <td>3 / 3</td>
                        <td class="text-primary"><b>3 / 4</b></td>
                        <td class="text-primary"><b>3 / 5</b></td>
                        <td>3 / 6</td>
                        <td class="text-primary"><b>3 / 7</b></td>
                        <td class="text-primary"><b>3 / 8</b></td>
                    </tr>
                    <tr>
                        <td><b>4</b></td>
                        <td>4 / 1</td>
                        <td>4 / 2</td>
                        <td class="text-primary"><b>4 / 3</b></td>
                        <td>4 / 4</td>
                        <td class="text-primary"><b>4 / 5</b></td>
                        <td class="text-primary"><b>4 / 6</b></td>
                        <td class="text-primary"><b>4 / 7</b></td>
                        <td>4 / 8</td>
                    </tr>
                    <tr>
                        <td><b>5</b></td>
                        <td>5 / 1</td>
                        <td class="text-primary"><b>5 / 2</b></td>
                        <td class="text-primary"><b>5 / 3</b></td>
                        <td class="text-primary"><b>5 / 4</b></td>
                        <td>5 / 5</td>
                        <td class="text-primary"><b>5 / 6</b></td>
                        <td class="text-primary"><b>5 / 7</b></td>
                        <td class="text-primary"><b>5 / 8</b></td>
                    </tr>
                    <tr>
                        <td><b>6</b></td>
                        <td>6 / 1</td>
                        <td>6 / 2</td>
                        <td>6 / 3</td>
                        <td class="text-primary"><b>6 / 4</b></td>
                        <td class="text-primary"><b>6 / 5</b></td>
                        <td>6 / 6</td>
                        <td class="text-primary"><b>6 / 7</b></td>
                        <td class="text-primary"><b>6 / 8</b></td>
                    </tr>
                    <tr>
                        <td><b>7</b></td>
                        <td>7 / 1</td>
                        <td class="text-primary"><b>7 / 2</b></td>
                        <td class="text-primary"><b>7 / 3</b></td>
                        <td class="text-primary"><b>7 / 4</b></td>
                        <td class="text-primary"><b>7 / 5</b></td>
                        <td class="text-primary"><b>7 / 6</b></td>
                        <td>7 / 7</td>
                        <td class="text-primary"><b>7 / 8</b></td>
                    </tr>
                    <tr>
                        <td><b>8</b></td>
                        <td>8 / 1</td>
                        <td>8 / 2</td>
                        <td class="text-primary"><b>8 / 3</b></td>
                        <td>8 / 4</td>
                        <td class="text-primary"><b>8 / 5</b></td>
                        <td class="text-primary"><b>8 / 6</b></td>
                        <td class="text-primary"><b>8 / 7</b></td>
                        <td>8 / 8</td>
                    </tr>
                    </tbody>
                </table>
                <div class="d-grid gap-3">
                    <button class="btn btn-success btn-sm" onclick="loadPolyrhythmMatrix()"><i class="fa-solid fa-arrow-down"></i> Load Matrix into Editor and Listen</button>
                </div>         
            </div>
        </p>
    </div>
</div>

<div class="card mt-1">
    <div class="m-3">

        <div class="input-group mb-5 mt-2 input-group-lg">
            <span class="input-group-text">Tempo (BPM)</span>
            <input class="form-control" type="number" id="bpm" value="60" min="1" onchange="stopPreview()">
        </div>

        <div class="row">
            <div class="col">
                <label>Metronome Sound A</label>
                <div class="input-group mb-3">
                        <select id="select-high" class="form-select" onchange="selectPresetSound('high', this.value)">
                            <option value="woodblock">Woodblock</option>
                            <option value="tamb">Tamb</option>
                            <option value="cabasa">Cabasa</option>
                        </select>
                    <button class="btn btn-secondary" onclick="previewSample('high')"><i class="fa-solid fa-circle-play"></i> Play Sound</button>
                </div>
                or
                <input class="form-control mt-2" type="file" id="file-high" accept="audio/wav,audio/mp3" onchange="loadCustomSound('high', this)">
            </div>

            <div class="col">
                <label>Metronome Sound B</label>
                <div class="input-group mb-3">
                        <select id="select-low" class="form-select" onchange="selectPresetSound('low', this.value)">
                            <option value="cabasa">Cabasa</option>
                            <option value="woodblock">Woodblock</option>
                            <option value="tamb">Tamb</option>
                        </select>
                    <button class="btn btn-secondary" onclick="previewSample('low')"><i class="fa-solid fa-circle-play"></i> Play Sound</button>
                </div>
                or
                <input class="form-control mt-2" type="file" id="file-low" accept="audio/wav,audio/mp3" onchange="loadCustomSound('low', this)">
            </div>
        </div>
    </div>
</div>

<div class="card mt-1">
    <div class="m-3">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th>Pulse A</th>
                    <th>Pulse B</th>
                    <th>Loops</th>
                    <th>Comment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="playlist-table-body">
            </tbody>
        </table>
        <div class="d-grid gap-3">
            <button class="btn btn-secondary btn-sm" onclick="addSection()"><i class="fa-solid fa-circle-plus"></i> Add Section</button>
        </div>
    </div>
</div>

<div class="card mt-1 mb-5">
    <div class="m-3">
        <div class="row">
            <div class="col">
                <div class="d-grid gap-3">
                    <button id="btn-play" class="btn btn-primary" onclick="toggleLivePreview()"><i class="fa-solid fa-circle-play"></i> Listen Live</button>
                </div>
            </div>
            <div class="col">
                <div class="d-grid gap-3">
                    <button class="btn btn-success" onclick="generateAudio()"><i class="fa-solid fa-cloud-arrow-down"></i> Download</button>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
const SAMPLE_RATE = 44100;
let audioCtx = null;
let currentSourceNodes = [];

const SOUND_PRESETS = {
    woodblock: "data:audio/wav;base64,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",
    tamb: "data:audio/wav;base64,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",
    cabasa:  "data:audio/wav;base64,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"
};

let soundBuffers = {
    high: null,
    low: null
};

let playlist = [
    { pulse_a: 1, pulse_b: 4, loops: 2, comment: 'Normal 16th Notes'},
    { pulse_a: 1, pulse_b: 3, loops: 2, comment: 'Normal Triplets'},
    { pulse_a: 2, pulse_b: 5, loops: 2, comment: 'Five over Two'},
    { pulse_a: 3, pulse_b: 4, loops: 2, comment: 'Four over Three'}
];

function getAudioContext() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    if (audioCtx.state === 'suspended') {
        audioCtx.resume();
    }
    return audioCtx;
}

async function initSounds() {
    const ctx = getAudioContext();
    const initialHigh = document.getElementById('select-high').value;
    const initialLow  = document.getElementById('select-low').value;

    soundBuffers.high = await urlToAudioBuffer(ctx, SOUND_PRESETS[initialHigh]);
    soundBuffers.low  = await urlToAudioBuffer(ctx, SOUND_PRESETS[initialLow]);
}
window.addEventListener('DOMContentLoaded', initSounds);

async function selectPresetSound(type, presetKey) {
    stopPreview();
    const ctx = getAudioContext();
    if (SOUND_PRESETS[presetKey]) {
        soundBuffers[type] = await urlToAudioBuffer(ctx, SOUND_PRESETS[presetKey]);
        document.getElementById(`file-${type}`).value = "";
    }
}

async function loadCustomSound(type, input) {
    if (!input.files || !input.files[0]) return;
    stopPreview();
    const file = input.files[0];
    const arrayBuffer = await file.arrayBuffer();
    const ctx = getAudioContext();
    soundBuffers[type] = await ctx.decodeAudioData(arrayBuffer);
}

function previewSample(type) {
    if (!soundBuffers[type]) return;
    const ctx = getAudioContext();
    const source = ctx.createBufferSource();
    source.buffer = soundBuffers[type];
    source.connect(ctx.destination);
    source.start();
}

function renderPlaylist() {
    const tbody = document.getElementById('playlist-table-body');
    tbody.innerHTML = '';

    if (playlist.length === 0) {
        tbody.innerHTML = `<tr><td></td></tr>`;
        return;
    }

    playlist.forEach((item, index) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="number" class="form-control" value="${item.pulse_a}" min="1" onchange="updateValue(${index}, 'pulse_a', this.value)">
            </td>
            <td>
                <input type="number" class="form-control" value="${item.pulse_b}" min="1" onchange="updateValue(${index}, 'pulse_b', this.value)">
            </td>
            <td>
                <input type="number" class="form-control" value="${item.loops}" min="1" onchange="updateValue(${index}, 'loops', this.value)">
            </td>
            <td>
                <input type="text" class="form-control" value="${item.comment}" onchange="updateValue(${index}, 'comment', this.value)">
            </td>
            <td>
            <span onclick="playRowPreview(${index})" style="color: #0d6efd; cursor: pointer; margin-right: 10px;" title="Zeile abspielen">
                <i class="fa-solid fa-circle-play"></i>
            </span>
            
            <span onclick="removeSection(${index})" style="color: #dc3545; cursor: pointer;" title="Löschen">
                <i class="fa-solid fa-circle-minus"></i>
            </span>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function updateValue(index, key, val) {
    const parsed = parseInt(val) || 1;
    playlist[index][key] = Math.max(1, parsed);
    stopPreview();
}

function addSection() {
    playlist.push({ pulse_a: 1, pulse_b: 1, loops: 1, comment: '' });
    renderPlaylist();
}

function removeSection(index) {
    playlist.splice(index, 1);
    renderPlaylist();
    stopPreview();
}

async function urlToAudioBuffer(ctx, url) {
    const response = await fetch(url);
    const arrayBuffer = await response.arrayBuffer();
    return await ctx.decodeAudioData(arrayBuffer);
}

let isPlaying = false;

function toggleLivePreview() {
    if (isPlaying) {
        stopPreview();
    } else {
        startPreview();
    }
}

function startPreview() {
    if (playlist.length === 0) return;
    const ctx = getAudioContext();
    
    stopPreview();

    const bpm = parseInt(document.getElementById('bpm').value) || 60;
    const quarter = 60 / bpm;
    const startTime = ctx.currentTime + 0.1;

    scheduleAudioEvents(ctx, startTime, quarter, (source) => {
        currentSourceNodes.push(source);
    });

    isPlaying = true;
    document.getElementById('btn-play').innerHTML = '<i class="fa-solid fa-circle-stop"></i> Stop';
    document.getElementById('btn-play').classList.replace('btn-primary', 'btn-secondary');
}

function stopPreview() {
    currentSourceNodes.forEach(source => {
        try { source.stop(); } catch(e) {}
    });
    currentSourceNodes = [];
    isPlaying = false;
    
    const btn = document.getElementById('btn-play');
    if (btn) {
        btn.innerHTML = '<i class="fa-solid fa-circle-play"></i> Listen Live';
        btn.classList.replace('btn-secondary', 'btn-primary');
    }
}

function scheduleAudioEvents(ctx, startTime, quarter, onSourceCreated, itemsToPlay = playlist) {
    let totalSeconds = 0;
    for (const part of itemsToPlay) {
        totalSeconds += quarter * part.pulse_a * part.loops;
    }

    let sectionStart = startTime;
    let nextMetroTime = startTime;
    const endTime = startTime + totalSeconds;

    while (nextMetroTime < endTime) {
        playScheduledSample(ctx, soundBuffers.high, nextMetroTime, onSourceCreated);
        nextMetroTime += quarter;
    }

    for (const part of itemsToPlay) {
        const barLength = quarter * part.pulse_a;
        const interval = barLength / part.pulse_b;

        for (let l = 0; l < part.loops; l++) {
            const loopStart = sectionStart + (l * barLength);
            for (let b = 0; b < part.pulse_b; b++) {
                const clickTime = loopStart + (b * interval);
                playScheduledSample(ctx, soundBuffers.low, clickTime, onSourceCreated);
            }
        }
        sectionStart += barLength * part.loops;
    }
}

function playRowPreview(index) {
    const item = playlist[index];
    if (!item) return;

    const ctx = getAudioContext();
    stopPreview();

    const bpm = parseInt(document.getElementById('bpm').value) || 60;
    const quarter = 60 / bpm;
    const startTime = ctx.currentTime + 0.1;

    scheduleAudioEvents(ctx, startTime, quarter, (source) => {
        currentSourceNodes.push(source);
    }, [item]);
}

function playScheduledSample(ctx, buffer, time, onSourceCreated) {
    if (!buffer) return;
    const source = ctx.createBufferSource();
    source.buffer = buffer;
    source.connect(ctx.destination);
    source.start(time);
    if (onSourceCreated) onSourceCreated(source);
}

async function generateAudio() {
    if (playlist.length === 0) {
        alert("Die Playlist ist leer.");
        return;
    }

    stopPreview();

    const bpm = parseInt(document.getElementById('bpm').value) || 60;
    const quarter = 60 / bpm;

    let totalSeconds = 0;
    for (const part of playlist) {
        totalSeconds += quarter * part.pulse_a * part.loops;
    }

    const offlineCtx = new OfflineAudioContext(1, SAMPLE_RATE * totalSeconds, SAMPLE_RATE);

    scheduleAudioEvents(offlineCtx, 0, quarter);

    const renderedBuffer = await offlineCtx.startRendering();
    const wavBlob = bufferToWave(renderedBuffer, renderedBuffer.length);
    downloadBlob(wavBlob, `polyrhythmus_${bpm}bpm.wav`);
}

function bufferToWave(abuffer, len) {
    let numOfChan = abuffer.numberOfChannels,
        length = len * numOfChan * 2 + 44,
        buffer = new ArrayBuffer(length),
        view = new DataView(buffer),
        channels = [], i, sample, offset = 0, pos = 0;

    function setUint16(data) { view.setUint16(pos, data, true); pos += 2; }
    function setUint32(data) { view.setUint32(pos, data, true); pos += 4; }

    setUint32(0x46464952); // "RIFF"
    setUint32(length - 8); 
    setUint32(0x45564157); // "WAVE"
    setUint32(0x20746d66); // "fmt "
    setUint32(16);
    setUint16(1);
    setUint16(numOfChan);
    setUint32(abuffer.sampleRate);
    setUint32(abuffer.sampleRate * 2 * numOfChan);
    setUint16(numOfChan * 2);
    setUint16(16);
    setUint32(0x61746164); // "data"
    setUint32(length - pos - 4);

    for (i = 0; i < abuffer.numberOfChannels; i++) channels.push(abuffer.getChannelData(i));

    while (offset < len) {
        for (i = 0; i < numOfChan; i++) {
            sample = Math.max(-1, Math.min(1, channels[i][offset]));
            sample = (0.5 + sample < 0 ? sample * 32768 : sample * 32767) | 0;
            view.setInt16(pos, sample, true);
            pos += 2;
        }
        offset++;
    }
    return new Blob([buffer], { type: "audio/wav" });
}

function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    URL.revokeObjectURL(url);
}

renderPlaylist();

function loadPolyrhythmMatrix(){
    playlist = [
        // Row 1
        { pulse_a: 1, pulse_b: 1, loops: 2, comment: 'One over One (= Quarter Notes)' },
        { pulse_a: 1, pulse_b: 2, loops: 2, comment: 'Two over One (= 8ths)' },
        { pulse_a: 1, pulse_b: 3, loops: 2, comment: 'Three over One (= Triplets)' },
        { pulse_a: 1, pulse_b: 4, loops: 2, comment: 'Four over One (= 16ths)' },
        { pulse_a: 1, pulse_b: 5, loops: 2, comment: 'Five over One (= Quintuplets)' },
        { pulse_a: 1, pulse_b: 6, loops: 2, comment: 'Six over One (= 16ths-Triplets)' },
        { pulse_a: 1, pulse_b: 7, loops: 2, comment: 'Seven over One (= Septuplets)' },
        { pulse_a: 1, pulse_b: 8, loops: 2, comment: 'Eight over One (= 32nds)' },

        // Row 2
        { pulse_a: 2, pulse_b: 1, loops: 2, comment: 'One over Two (= Half Notes)' },
        { pulse_a: 2, pulse_b: 2, loops: 2, comment: 'Two over Two (= Quarter Notes)' },
        { pulse_a: 2, pulse_b: 3, loops: 2, comment: 'Three over Two' },
        { pulse_a: 2, pulse_b: 4, loops: 2, comment: 'Four over Two (= 8ths)' },
        { pulse_a: 2, pulse_b: 5, loops: 2, comment: 'Five over Two' },
        { pulse_a: 2, pulse_b: 6, loops: 2, comment: 'Six over Two (= Triplets)' },
        { pulse_a: 2, pulse_b: 7, loops: 2, comment: 'Seven over Two' },
        { pulse_a: 2, pulse_b: 8, loops: 2, comment: 'Eight over Two (= 16ths)' },

        // Row 3
        { pulse_a: 3, pulse_b: 1, loops: 2, comment: 'One over Three' },
        { pulse_a: 3, pulse_b: 2, loops: 2, comment: 'Two over Three' },
        { pulse_a: 3, pulse_b: 3, loops: 2, comment: 'Three over Three (= Quarter Notes)' },
        { pulse_a: 3, pulse_b: 4, loops: 2, comment: 'Four over Three' },
        { pulse_a: 3, pulse_b: 5, loops: 2, comment: 'Five over Three' },
        { pulse_a: 3, pulse_b: 6, loops: 2, comment: 'Six over Three (= 8ths)' },
        { pulse_a: 3, pulse_b: 7, loops: 2, comment: 'Seven over Three' },
        { pulse_a: 3, pulse_b: 8, loops: 2, comment: 'Eight over Three' },

        // Row 4
        { pulse_a: 4, pulse_b: 1, loops: 2, comment: 'One over Four' },
        { pulse_a: 4, pulse_b: 2, loops: 2, comment: 'Two over Four (= Half Notes)' },
        { pulse_a: 4, pulse_b: 3, loops: 2, comment: 'Three over Four' },
        { pulse_a: 4, pulse_b: 4, loops: 2, comment: 'Four over Four (= Quarter Notes)' },
        { pulse_a: 4, pulse_b: 5, loops: 2, comment: 'Five over Four' },
        { pulse_a: 4, pulse_b: 6, loops: 2, comment: 'Six over Four' },
        { pulse_a: 4, pulse_b: 7, loops: 2, comment: 'Seven over Four' },
        { pulse_a: 4, pulse_b: 8, loops: 2, comment: 'Eight over Four (= 8ths)' },

        // Row 5
        { pulse_a: 5, pulse_b: 1, loops: 2, comment: 'One over Five' },
        { pulse_a: 5, pulse_b: 2, loops: 2, comment: 'Two over Five' },
        { pulse_a: 5, pulse_b: 3, loops: 2, comment: 'Three over Five' },
        { pulse_a: 5, pulse_b: 4, loops: 2, comment: 'Four over Five' },
        { pulse_a: 5, pulse_b: 5, loops: 2, comment: 'Five over Five (= Quarter Notes)' },
        { pulse_a: 5, pulse_b: 6, loops: 2, comment: 'Six over Five' },
        { pulse_a: 5, pulse_b: 7, loops: 2, comment: 'Seven over Five' },
        { pulse_a: 5, pulse_b: 8, loops: 2, comment: 'Eight over Five' },

        // Row 6
        { pulse_a: 6, pulse_b: 1, loops: 2, comment: 'One over Six' },
        { pulse_a: 6, pulse_b: 2, loops: 2, comment: 'Two over Six (= Triplets)' },
        { pulse_a: 6, pulse_b: 3, loops: 2, comment: 'Three over Six' },
        { pulse_a: 6, pulse_b: 4, loops: 2, comment: 'Four over Six (= 2 / 3)' },
        { pulse_a: 6, pulse_b: 5, loops: 2, comment: 'Five over Six' },
        { pulse_a: 6, pulse_b: 6, loops: 2, comment: 'Six over Six (= Quarter Notes)' },
        { pulse_a: 6, pulse_b: 7, loops: 2, comment: 'Seven over Six' },
        { pulse_a: 6, pulse_b: 8, loops: 2, comment: 'Eight over Six (= 4 / 3)' },

        // Row 7
        { pulse_a: 7, pulse_b: 1, loops: 2, comment: 'One over Seven' },
        { pulse_a: 7, pulse_b: 2, loops: 2, comment: 'Two over Seven' },
        { pulse_a: 7, pulse_b: 3, loops: 2, comment: 'Three over Seven' },
        { pulse_a: 7, pulse_b: 4, loops: 2, comment: 'Four over Seven' },
        { pulse_a: 7, pulse_b: 5, loops: 2, comment: 'Five over Seven' },
        { pulse_a: 7, pulse_b: 6, loops: 2, comment: 'Six over Seven' },
        { pulse_a: 7, pulse_b: 7, loops: 2, comment: 'Seven over Seven (= Quarter Notes)' },
        { pulse_a: 7, pulse_b: 8, loops: 2, comment: 'Eight over Seven' },

        // Row 8
        { pulse_a: 8, pulse_b: 1, loops: 2, comment: 'One over Eight' },
        { pulse_a: 8, pulse_b: 2, loops: 2, comment: 'Two over Eight' },
        { pulse_a: 8, pulse_b: 3, loops: 2, comment: 'Three over Eight' },
        { pulse_a: 8, pulse_b: 4, loops: 2, comment: 'Four over Eight (= Half Notes)' },
        { pulse_a: 8, pulse_b: 5, loops: 2, comment: 'Five over Eight' },
        { pulse_a: 8, pulse_b: 6, loops: 2, comment: 'Six over Eight (= 3 / 4)' },
        { pulse_a: 8, pulse_b: 7, loops: 2, comment: 'Seven over Eight' },
        { pulse_a: 8, pulse_b: 8, loops: 2, comment: 'Eight over Eight (=Quarter Notes)' }
    ]
    renderPlaylist();
}
</script>

<?php require __DIR__ . '/footer.php'; ?>
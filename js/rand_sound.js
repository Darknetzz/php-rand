/**
 * Sound effects for the playful tools (wheel, 8-ball, dice, coins, cards, shuffler).
 * Everything is synthesized with the Web Audio API, so there are no audio files.
 * The on/off choice is stored in randUiPrefs (js/rand_ui_boot.js); every change
 * fires "randsoundchange" on document so the controls in js/rand.js can follow.
 */
(function () {
    var MASTER_GAIN = 0.35;
    var MAX_VOICES = 64;
    var TICK_MIN_INTERVAL = 0.035; // seconds between wheel ticks
    var MAX_RESUME_WAIT = 400; // ms; later than this the sound no longer fits the animation

    var ctx = null;
    var master = null;
    var noiseBuffer = null;
    var lastTick = -1;
    var live = new Set(); // playing and scheduled sources

    function isEnabled() {
        return !window.randUiPrefs || window.randUiPrefs.read().sound;
    }

    function stopAll() {
        live.forEach(function (source) {
            try { source.stop(); } catch (e) {}
        });
        live.clear();
    }

    function notify() {
        if (!isEnabled()) {
            stopAll();
        }
        document.dispatchEvent(new CustomEvent("randsoundchange"));
    }

    function setEnabled(on) {
        if (window.randUiPrefs) {
            var p = window.randUiPrefs.read();
            p.sound = !!on;
            window.randUiPrefs.save(p);
        }
        notify();
    }

    function getContext() {
        var Ctor = window.AudioContext || window.webkitAudioContext;
        if (!ctx && Ctor) {
            ctx = new Ctor();
            var limiter = ctx.createDynamicsCompressor();
            master = ctx.createGain();
            master.gain.value = MASTER_GAIN;
            master.connect(limiter);
            limiter.connect(ctx.destination);

            noiseBuffer = ctx.createBuffer(1, ctx.sampleRate, ctx.sampleRate);
            var data = noiseBuffer.getChannelData(0);
            for (var i = 0; i < data.length; i++) {
                data[i] = Math.random() * 2 - 1;
            }
        }
        return ctx;
    }

    function jitter(value, amount) {
        return value * (1 + (Math.random() * 2 - 1) * amount);
    }

    /** Run a source through a percussive envelope; `nodes` are optional filters in between. */
    function strike(source, nodes, at, duration, volume, attack, offset) {
        if (live.size >= MAX_VOICES) {
            return;
        }
        var gain = ctx.createGain();
        gain.gain.setValueAtTime(0.0001, at);
        gain.gain.linearRampToValueAtTime(volume, at + attack);
        gain.gain.exponentialRampToValueAtTime(0.0001, at + duration);
        nodes.concat(gain, master).reduce(function (from, to) {
            from.connect(to);
            return to;
        }, source);
        live.add(source);
        source.onended = function () {
            live.delete(source);
            gain.disconnect();
        };
        source.start(at, offset);
        source.stop(at + duration + 0.02);
    }

    function tone(at, freq, duration, volume, type, endFreq) {
        var osc = ctx.createOscillator();
        osc.type = type || "sine";
        osc.frequency.setValueAtTime(freq, at);
        if (endFreq) {
            osc.frequency.exponentialRampToValueAtTime(endFreq, at + duration);
        }
        strike(osc, [], at, duration, volume, 0.004);
    }

    function noise(at, freq, q, duration, volume, filterType) {
        var source = ctx.createBufferSource();
        source.buffer = noiseBuffer;
        var filter = ctx.createBiquadFilter();
        filter.type = filterType || "bandpass";
        filter.frequency.value = freq;
        filter.Q.value = q;
        strike(source, [filter], at, duration, volume, 0.002, Math.random() * 0.5);
    }

    // Each sound gets its start time (AudioContext clock), volume (0-1) and the play() options.
    var SOUNDS = {
        "wheel-tick": function (at, v) {
            if (at - lastTick < TICK_MIN_INTERVAL) {
                return;
            }
            lastTick = at;
            noise(at, 2600, 3, 0.03, 0.7 * v);
            tone(at, 1100, 0.03, 0.25 * v, "triangle", 600);
        },
        "wheel-win": function (at, v) {
            [523.25, 659.25, 783.99, 1046.5].forEach(function (freq, i) {
                tone(at + i * 0.1, freq, i === 3 ? 0.7 : 0.22, 0.4 * v, "triangle");
            });
        },
        "ball-shake": function (at, v) {
            // One slosh per direction change of the eightball-shake keyframes (0.7 s).
            [0, 0.14, 0.28, 0.42, 0.56].forEach(function (delay) {
                noise(at + delay, jitter(480, 0.25), 1.5, 0.16, 0.9 * v);
                tone(at + delay + 0.03, jitter(260, 0.2), 0.09, 0.25 * v, "sine", 520);
            });
        },
        "ball-reveal": function (at, v, opts) {
            var notes = {
                positive: [523.25, 659.25, 783.99],
                negative: [392, 349.23, 293.66]
            }[opts.tone] || [440, 493.88, 440];
            notes.forEach(function (freq, i) {
                tone(at + i * 0.14, freq, 0.7, 0.35 * v);
                tone(at + i * 0.14, freq * 2, 0.4, 0.1 * v);
            });
        },
        "dice": function (at, v) {
            noise(at, jitter(1900, 0.25), 2, 0.05, 1 * v);
            tone(at, jitter(420, 0.2), 0.06, 0.5 * v, "triangle", 180);
        },
        "coin-flip": function (at, v) {
            tone(at, 2350, 0.5, 0.25 * v);
            tone(at, 3720, 0.35, 0.12 * v);
        },
        "coin": function (at, v) {
            var pitch = jitter(1, 0.05);
            noise(at, 5200, 2, 0.02, 0.4 * v);
            tone(at, 3100 * pitch, 0.16, 0.25 * v);
            tone(at, 4650 * pitch, 0.1, 0.14 * v);
        },
        "card": function (at, v) {
            noise(at, jitter(3200, 0.15), 0.8, 0.06, 0.6 * v);
            noise(at + 0.01, 500, 1, 0.04, 0.5 * v);
        },
        "shuffle": function (at, v) {
            for (var i = 0; i < 18; i++) {
                noise(at + i * 0.026, jitter(2800, 0.3), 1, 0.035, (0.25 + 0.02 * i) * v);
            }
            noise(at + 0.54, 700, 1, 0.08, 0.7 * v);
        }
    };

    /**
     * Create/resume the audio context. Call it from the user's click: browsers block
     * audio that isn't tied to one, and the server's answer arrives later.
     */
    function unlock() {
        try {
            if (isEnabled() && getContext() && ctx.state !== "running") {
                ctx.resume().catch(function () {});
            }
        } catch (e) {}
    }

    /**
     * @param {string} name Key of SOUNDS
     * @param {{delay?: number, volume?: number, tone?: string}} [opts] delay in seconds
     */
    function play(name, opts) {
        opts = opts || {};
        try {
            if (!SOUNDS[name] || document.hidden || !isEnabled() || !getContext()) {
                return;
            }
            var start = function () {
                SOUNDS[name](ctx.currentTime + (opts.delay || 0), opts.volume === undefined ? 1 : opts.volume, opts);
            };
            if (ctx.state === "running") {
                start();
                return;
            }
            // Scheduling on a suspended clock would play everything in one burst later.
            var asked = performance.now();
            ctx.resume().then(function () {
                if (performance.now() - asked < MAX_RESUME_WAIT && isEnabled()) {
                    start();
                }
            }).catch(function () {});
        } catch (e) {
            console.warn("[randSound] " + name + ": " + e.message);
        }
    }

    // Muted or unmuted in another tab.
    window.addEventListener("storage", function (e) {
        if (window.randUiPrefs && (e.key === window.randUiPrefs.KEY || e.key === null)) {
            notify();
        }
    });

    window.randSound = { play: play, unlock: unlock, isEnabled: isEnabled, setEnabled: setEnabled };
})();

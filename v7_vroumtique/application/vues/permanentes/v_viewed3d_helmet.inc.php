<!-- Viewer 3D Casque — à placer après le <body> -->

<div id="viewer3d-helmet-container">
    <canvas id="viewer3d-helmet"></canvas>
    <div id="viewer3d-helmet-label">Haas F1 Helmet</div>
    <div id="viewer3d-helmet-loading">Chargement du casque...</div>
</div>

<style>
#viewer3d-helmet-container {
    position: fixed;
    right: 0;
    top: 90px;
    bottom: 0;
    width: calc((100vw - 1050px) / 2);
    min-width: 80px;
    z-index: 10;

    display: flex;
    flex-direction: column;        /* 🔥 important */
    align-items: center;
    justify-content: center;       /* 🔥 centre verticalement */

    pointer-events: none;
}

#viewer3d-helmet {
    width: 100%;
    height: 100%;
    display: block;
    pointer-events: auto;
}

#viewer3d-helmet-label {
    position: absolute;
    bottom: 12px;
    left: 0;
    right: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: rgba(255,255,255,0.6);
    text-align: center;
}

#viewer3d-helmet-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 0.7rem;
    color: rgba(200,200,200,0.5);
    text-transform: uppercase;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

<script>
(function() {

    const canvas  = document.getElementById('viewer3d-helmet');
    const loading = document.getElementById('viewer3d-helmet-loading');
    const container = document.getElementById('viewer3d-helmet-container');

    // ── Renderer ─────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.outputEncoding = THREE.sRGBEncoding;

    // 🔥 luminosité boostée
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.8;

    function getSize() {
        return {
            w: container.offsetWidth || 200,
            h: container.offsetHeight || 400
        };
    }

    function resize() {
        const { w, h } = getSize();
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }

    const scene = new THREE.Scene();

    const { w, h } = getSize();
    const camera = new THREE.PerspectiveCamera(45, w / h, 0.01, 100);
    camera.position.set(0, 1.5, 2);

    resize();
    window.addEventListener('resize', resize);

    // ── Lumières (boostées) ─────────────
    const ambient = new THREE.AmbientLight(0xffffff, 1.5);
    scene.add(ambient);

    const dirLight = new THREE.DirectionalLight(0xffffff, 3);
    dirLight.position.set(5, 10, 5);
    scene.add(dirLight);

    const redLight = new THREE.PointLight(0xff0000, 2, 6);
    redLight.position.set(-2, 1, 1);
    scene.add(redLight);

    // ── Loader GLB ──────────────────────
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';

    script.onload = function() {

        const loader = new THREE.GLTFLoader();

        loader.load(
            'public/models/casque_haas.glb',

            function(gltf) {
                loading.style.display = 'none';

                const model = gltf.scene;

                const box = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const size   = box.getSize(new THREE.Vector3());

                model.position.sub(center);

                // 🔥 correction verticale (IMPORTANT)
                model.position.y += size.y * 0.25;
                model.position.x -= center.x;
                model.position.y -= center.y;
                model.position.z -= center.z;

                // ajuste légèrement vers le haut
                model.position.y += size.y * 0.3;

                const maxDim = Math.max(size.x, size.y, size.z);
                camera.position.set(0, maxDim * 1.2, maxDim * 2);

                const pivot = new THREE.Group();
                pivot.add(model);
                scene.add(pivot);
                pivot.rotation.y = angle;
            },

            function(xhr) {
                const pct = Math.round(xhr.loaded / xhr.total * 100);
                loading.textContent = 'Chargement ' + pct + '%';
            },

            function() {
                loading.textContent = 'Erreur chargement casque';
            }
        );
    };

    document.head.appendChild(script);

    // ── Rotation demi-tour uniquement ───
    let time = 0;

    function animate() {
        requestAnimationFrame(animate);

        time += 0.02;

        const maxAngle = Math.PI / 2;
        const angle = Math.sin(time) * maxAngle;

        scene.rotation.y = angle; // rotation horizontale

        renderer.render(scene, camera);
    }

    animate();

})();
</script>
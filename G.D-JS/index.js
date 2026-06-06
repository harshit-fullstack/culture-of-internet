document.addEventListener("DOMContentLoaded", () => {
    // Scene, Camera, Renderer Setup
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = window.innerWidth < 768 ? 6 : 5; // Adjusting camera for small screens

    const renderer = new THREE.WebGLRenderer({ canvas: document.getElementById("torusCanvas"), antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    document.body.appendChild(renderer.domElement);

    // Torus Geometry with Sci-Fi Look
    const geometry = new THREE.TorusGeometry(2.2, 0.5, 32, 100);
    const material = new THREE.MeshStandardMaterial({
        color: 0xffd700, // Gold color
        emissive: 0xffcc00, // Glowing effect
        emissiveIntensity: 0.7,
        metalness: 1,
        roughness: 0.2
    });
    const torus = new THREE.Mesh(geometry, material);
    scene.add(torus);

    // Lights (Point + Ambient)
    const pointLight = new THREE.PointLight(0x0099ff, 2, 100);
    pointLight.position.set(3, 3, 3);
    scene.add(pointLight);

    const ambientLight = new THREE.AmbientLight(0x404040, 1.5);
    scene.add(ambientLight);

    // GSAP Animation for Rotation
    gsap.to(torus.rotation, { y: Math.PI * 2, duration: 5, repeat: -1, ease: "power1.inOut" });

    // Animation Loop
    function animate() {
        requestAnimationFrame(animate);
        torus.rotation.x += 0.01;
        torus.rotation.y += 0.005;
        renderer.render(scene, camera);
    }
    animate();

    // // Responsive Window Resize
    window.addEventListener("resize", () => {
        const width = window.innerWidth;
        const height = window.innerHeight;
        renderer.setSize(width, height);
        camera.aspect = width / height;
        camera.position.z = width < 768 ? 6 : 5; // Adjust camera distance for mobile
        camera.updateProjectionMatrix();
    });

    // // Mouse Movement Tracking
    // document.addEventListener("mousemove", (event) => {
    //     const mouseX = (event.clientX / window.innerWidth) * 2 - 1;
    //     const mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
    //     torus.position.x = mouseX * 5;
    //     torus.position.y = mouseY * 5;
    // });

     // Mouse Movement Rotation
     document.addEventListener("mousemove", (event) => {
        const mouseX = (event.clientX / window.innerWidth) * 2 - 1;
        const mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
        torus.rotation.x = mouseY * Math.PI / 4; // Rotate up/down based on mouse Y
        torus.rotation.y = mouseX * Math.PI / 4; // Rotate left/right based on mouse X
    });
});

document.querySelector(".menu-toggle").addEventListener("click", () => {
    document.querySelector("nav ul").classList.toggle("active");
});

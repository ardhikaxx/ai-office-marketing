import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

/**
 * AI OFFICE MARKETING — Interactive 3D Virtual Office (Three.js)
 * Features: 7 Division Rooms + Central Meeting Hub, WASD/Arrow Avatar Movement,
 * Mouse Orbit/Zoom/Pan, Direct Click Raycasting, Proximity Interaction Prompt,
 * Animated Low-Poly AI Agents with Live Status Indicators & Computer Activity Glow.
 */
export function initOffice3D(config) {
    const container = document.getElementById(config.containerId);
    if (!container) return;

    // 1. Check WebGL availability
    const testCanvas = document.createElement('canvas');
    const gl = testCanvas.getContext('webgl2') || testCanvas.getContext('webgl') || testCanvas.getContext('experimental-webgl');
    if (!gl) {
        config.onWebGLUnsupported?.();
        return;
    }

    const roomsData = config.payload.rooms || [];
    const projectInfo = config.payload.project || { name: 'AI OFFICE MARKETING', progress_percent: 0, completed_tasks: 0, total_tasks: 93 };

    // 2. Renderer & Scene
    const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    container.innerHTML = '';
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#131311');
    scene.fog = new THREE.Fog('#131311', 45, 92);

    // 3. Camera & OrbitControls (Isometric / Third-Person Hybrid)
    const camera = new THREE.PerspectiveCamera(42, container.clientWidth / container.clientHeight, 0.1, 160);
    camera.position.set(-2, 26, 34);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.07;
    controls.maxPolarAngle = Math.PI / 2.25;
    controls.minPolarAngle = 0.28;
    controls.minDistance = 8;
    controls.maxDistance = 54;
    controls.target.set(2.0, 0.5, 0);

    // 4. Lighting (Warm Architectural Studio Office Ambience)
    const hemiLight = new THREE.HemisphereLight(0xf5f4f0, 0x1b1b18, 0.95);
    scene.add(hemiLight);

    const mainDirLight = new THREE.DirectionalLight(0xf6f6ee, 1.2);
    mainDirLight.position.set(16, 28, 18);
    mainDirLight.castShadow = true;
    mainDirLight.shadow.mapSize.width = 1024;
    mainDirLight.shadow.mapSize.height = 1024;
    mainDirLight.shadow.camera.near = 5;
    mainDirLight.shadow.camera.far = 75;
    mainDirLight.shadow.camera.left = -26;
    mainDirLight.shadow.camera.right = 26;
    mainDirLight.shadow.camera.top = 22;
    mainDirLight.shadow.camera.bottom = -22;
    scene.add(mainDirLight);

    const accentFillLight = new THREE.DirectionalLight(0xe0561f, 0.32);
    accentFillLight.position.set(-18, 14, -14);
    scene.add(accentFillLight);

    // 5. Procedural Textures Helper
    function createFloorTexture() {
        const c = document.createElement('canvas');
        c.width = 256;
        c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#1b1b18';
        ctx.fillRect(0, 0, 256, 256);
        ctx.strokeStyle = '#37372f';
        ctx.lineWidth = 2;
        ctx.strokeRect(0, 0, 256, 256);
        ctx.strokeStyle = '#262520';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(128, 0); ctx.lineTo(128, 256);
        ctx.moveTo(0, 128); ctx.lineTo(256, 128);
        ctx.stroke();
        const tex = new THREE.CanvasTexture(c);
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(16, 11);
        return tex;
    }

    function createSignTexture(title, subtitle, accentColor) {
        const c = document.createElement('canvas');
        c.width = 512;
        c.height = 148;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#1b1b18';
        ctx.fillRect(0, 0, 512, 148);
        ctx.strokeStyle = accentColor;
        ctx.lineWidth = 8;
        ctx.strokeRect(4, 4, 504, 140);
        ctx.fillStyle = accentColor;
        ctx.fillRect(4, 4, 504, 18);

        ctx.fillStyle = '#f6f6ee';
        ctx.font = 'bold 34px "Plus Jakarta Sans", Arial, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(title, 256, 74);

        ctx.fillStyle = '#b9b7ac';
        ctx.font = '600 22px "Plus Jakarta Sans", Arial, sans-serif';
        ctx.fillText(subtitle, 256, 114);
        const tex = new THREE.CanvasTexture(c);
        tex.needsUpdate = true;
        return tex;
    }

    function createInfoBoardTexture(info) {
        const c = document.createElement('canvas');
        c.width = 512;
        c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#1b1b18';
        ctx.fillRect(0, 0, 512, 256);
        ctx.strokeStyle = '#e0561f';
        ctx.lineWidth = 6;
        ctx.strokeRect(4, 4, 504, 248);

        ctx.fillStyle = '#ed9978';
        ctx.font = 'bold 20px Arial, sans-serif';
        ctx.fillText('AI OFFICE MARKETING — PAPAN PROYEK', 28, 42);

        ctx.fillStyle = '#f6f6ee';
        ctx.font = 'bold 30px Arial, sans-serif';
        ctx.fillText(String(info.name || '').slice(0, 26), 28, 92);

        ctx.fillStyle = '#b9b7ac';
        ctx.font = '20px Arial, sans-serif';
        ctx.fillText(`Progres 93 Tugas: ${info.completed_tasks}/${info.total_tasks} Selesai (${info.progress_percent}%)`, 28, 140);

        // Progress Bar
        ctx.fillStyle = '#37372f';
        ctx.fillRect(28, 162, 456, 26);
        ctx.fillStyle = '#e0561f';
        const fillW = Math.max(8, Math.round(456 * ((info.progress_percent || 0) / 100)));
        ctx.fillRect(28, 162, fillW, 26);

        ctx.fillStyle = '#d0cfc8';
        ctx.font = '18px Arial, sans-serif';
        ctx.fillText('Klik ruangan mana saja atau gerakkan avatar (WASD)', 28, 224);

        const tex = new THREE.CanvasTexture(c);
        tex.needsUpdate = true;
        return tex;
    }

    // 6. Main Office Floor Slab & Outer Architectural Shell
    const OFFICE_W = 40;
    const OFFICE_D = 28;
    const PLAYER_RADIUS = 0.45;
    const WORLD_MIN_X = -OFFICE_W / 2 + 0.15 + PLAYER_RADIUS;
    const WORLD_MAX_X = OFFICE_W / 2 - 0.15 - PLAYER_RADIUS;
    const WORLD_MIN_Z = -OFFICE_D / 2 + 0.15 + PLAYER_RADIUS;
    const WORLD_MAX_Z = OFFICE_D / 2 - 0.15 - PLAYER_RADIUS;

    // Solid 2D (XZ) Collision Registry — prevents walking/clipping through ANY wall, furniture, plant, or AI agent
    const solidColliders = [];

    function addBoxCollider(cx, cz, width, depth, tag = 'object') {
        solidColliders.push({
            type: 'box',
            minX: cx - width / 2,
            maxX: cx + width / 2,
            minZ: cz - depth / 2,
            maxZ: cz + depth / 2,
            tag,
        });
    }

    function addCircleCollider(cx, cz, radius, tag = 'object') {
        solidColliders.push({
            type: 'circle',
            x: cx,
            z: cz,
            r: radius,
            tag,
        });
    }

    function resolveCollision(x, z, radius = PLAYER_RADIUS) {
        let px = x;
        let pz = z;

        for (let iter = 0; iter < 4; iter++) {
            for (let i = 0; i < solidColliders.length; i++) {
                const c = solidColliders[i];
                if (c.type === 'box') {
                    const closestX = Math.max(c.minX, Math.min(px, c.maxX));
                    const closestZ = Math.max(c.minZ, Math.min(pz, c.maxZ));
                    const vx = px - closestX;
                    const vz = pz - closestZ;
                    const distSq = vx * vx + vz * vz;

                    if (distSq < radius * radius) {
                        if (distSq > 1e-8) {
                            const dist = Math.sqrt(distSq);
                            const push = radius - dist;
                            px += (vx / dist) * push;
                            pz += (vz / dist) * push;
                        } else {
                            // Center landed inside box: eject cleanly along nearest face
                            const dLeft = Math.abs(px - c.minX);
                            const dRight = Math.abs(c.maxX - px);
                            const dTop = Math.abs(pz - c.minZ);
                            const dBottom = Math.abs(c.maxZ - pz);
                            const minD = Math.min(dLeft, dRight, dTop, dBottom);
                            if (minD === dLeft) px = c.minX - radius;
                            else if (minD === dRight) px = c.maxX + radius;
                            else if (minD === dTop) pz = c.minZ - radius;
                            else pz = c.maxZ + radius;
                        }
                    }
                } else if (c.type === 'circle') {
                    const vx = px - c.x;
                    const vz = pz - c.z;
                    const minDist = radius + c.r;
                    const distSq = vx * vx + vz * vz;
                    if (distSq < minDist * minDist) {
                        if (distSq > 1e-8) {
                            const dist = Math.sqrt(distSq);
                            const push = minDist - dist;
                            px += (vx / dist) * push;
                            pz += (vz / dist) * push;
                        } else {
                            pz += minDist;
                        }
                    }
                }
            }

            px = THREE.MathUtils.clamp(px, WORLD_MIN_X, WORLD_MAX_X);
            pz = THREE.MathUtils.clamp(pz, WORLD_MIN_Z, WORLD_MAX_Z);
        }

        return { x: px, z: pz };
    }

    function movePlayerWithCollision(dx, dz) {
        const totalDist = Math.hypot(dx, dz);
        if (totalDist <= 1e-6) return false;

        const prevX = player.position.x;
        const prevZ = player.position.z;
        // Sub-step movement so thin glass walls can never be tunneled through on frame spikes
        const steps = Math.max(1, Math.ceil(totalDist / 0.16));
        const stepX = dx / steps;
        const stepZ = dz / steps;

        let curX = prevX;
        let curZ = prevZ;
        for (let s = 0; s < steps; s++) {
            const next = resolveCollision(curX + stepX, curZ + stepZ, PLAYER_RADIUS);
            curX = next.x;
            curZ = next.z;
        }

        player.position.x = curX;
        player.position.z = curZ;
        return Math.hypot(curX - prevX, curZ - prevZ) > 1e-4;
    }

    const floorBase = new THREE.Mesh(
        new THREE.BoxGeometry(OFFICE_W, 0.6, OFFICE_D),
        new THREE.MeshStandardMaterial({ map: createFloorTexture(), roughness: 0.78, metalness: 0.08 })
    );
    floorBase.position.y = -0.3;
    floorBase.receiveShadow = true;
    scene.add(floorBase);

    // Subtle outer border trim
    const outerRimMat = new THREE.MeshStandardMaterial({ color: 0x37362f, roughness: 0.55, metalness: 0.25 });
    const backWall = new THREE.Mesh(new THREE.BoxGeometry(OFFICE_W, 3.2, 0.3), outerRimMat);
    backWall.position.set(0, 1.6, -OFFICE_D / 2);
    backWall.receiveShadow = true;
    scene.add(backWall);

    const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.3, 3.2, OFFICE_D), outerRimMat);
    leftWall.position.set(-OFFICE_W / 2, 1.6, 0);
    scene.add(leftWall);

    const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.3, 3.2, OFFICE_D), outerRimMat);
    rightWall.position.set(OFFICE_W / 2, 1.6, 0);
    scene.add(rightWall);

    // Central Walkway Corridor
    const corridorMat = new THREE.MeshStandardMaterial({ color: 0x1f1c14, roughness: 0.68 });
    const mainCorridor = new THREE.Mesh(new THREE.BoxGeometry(OFFICE_W - 2, 0.04, 4.4), corridorMat);
    mainCorridor.position.set(0, 0.02, 0);
    mainCorridor.receiveShadow = true;
    scene.add(mainCorridor);

    // Warm Spicy Paprika guide strips along corridor
    const stripMat = new THREE.MeshStandardMaterial({ color: 0xe0561f, emissive: 0xb44418, emissiveIntensity: 0.55 });
    const stripN = new THREE.Mesh(new THREE.BoxGeometry(OFFICE_W - 4, 0.05, 0.09), stripMat);
    stripN.position.set(0, 0.03, -2.2);
    const stripS = stripN.clone();
    stripS.position.set(0, 0.03, 2.2);
    scene.add(stripN, stripS);

    // 7. Decorative Potted Plant Factory (Terracotta Pots & Olive Foliage)
    function createPlant(x, z) {
        const g = new THREE.Group();
        const pot = new THREE.Mesh(
            new THREE.CylinderGeometry(0.32, 0.24, 0.5, 8),
            new THREE.MeshStandardMaterial({ color: 0x873312, roughness: 0.65 })
        );
        pot.position.y = 0.25;
        pot.castShadow = true;
        const foliage1 = new THREE.Mesh(
            new THREE.DodecahedronGeometry(0.45, 0),
            new THREE.MeshStandardMaterial({ color: 0x646435, roughness: 0.7 })
        );
        foliage1.position.y = 0.85;
        foliage1.castShadow = true;
        const foliage2 = new THREE.Mesh(
            new THREE.DodecahedronGeometry(0.32, 0),
            new THREE.MeshStandardMaterial({ color: 0x868646, roughness: 0.7 })
        );
        foliage2.position.set(0.18, 1.12, 0.1);
        g.add(pot, foliage1, foliage2);
        g.position.set(x, 0, z);
        scene.add(g);
        addCircleCollider(x, z, 0.50, 'plant');
    }

    // Place plants cleanly around co-working area & corners
    createPlant(-18.5, -1.8);
    createPlant(18.5, -1.8);
    createPlant(-18.5, 1.8);
    createPlant(18.5, 1.8);
    createPlant(-15.5, 9.0);
    createPlant(15.5, 9.0);

    // 8. Central Hub: Meeting Area & Project Information Board
    const interactables = [];
    const clickableMeshes = [];

    // Meeting table (left-center)
    const hubGroup = new THREE.Group();
    const meetingCarpet = new THREE.Mesh(
        new THREE.BoxGeometry(6.8, 0.05, 3.6),
        new THREE.MeshStandardMaterial({ color: 0x1f1c14, roughness: 0.85 })
    );
    meetingCarpet.position.set(-6.5, 0.025, 0);
    hubGroup.add(meetingCarpet);

    const meetingTable = new THREE.Mesh(
        new THREE.BoxGeometry(3.4, 0.14, 1.6),
        new THREE.MeshStandardMaterial({ color: 0x5c543d, roughness: 0.45, metalness: 0.15 })
    );
    meetingTable.position.set(-6.5, 0.76, 0);
    meetingTable.castShadow = true;
    hubGroup.add(meetingTable);
    addBoxCollider(-6.5, 0, 3.4, 1.6, 'meeting-table');

    const tableLeg = new THREE.Mesh(
        new THREE.CylinderGeometry(0.25, 0.35, 0.72, 10),
        new THREE.MeshStandardMaterial({ color: 0x37372f })
    );
    tableLeg.position.set(-6.5, 0.36, 0);
    hubGroup.add(tableLeg);

    // 4 meeting chairs
    [[-7.5, -1.15], [-5.5, -1.15], [-7.5, 1.15], [-5.5, 1.15]].forEach(([cx, cz]) => {
        const chair = new THREE.Mesh(
            new THREE.BoxGeometry(0.55, 0.48, 0.55),
            new THREE.MeshStandardMaterial({ color: 0xb44418, roughness: 0.6 })
        );
        chair.position.set(cx, 0.28, cz);
        chair.castShadow = true;
        hubGroup.add(chair);
        addBoxCollider(cx, cz, 0.58, 0.58, 'meeting-chair');
    });

    // Central Project Info Board (right-center)
    const boardStand = new THREE.Mesh(
        new THREE.BoxGeometry(4.4, 2.2, 0.18),
        new THREE.MeshStandardMaterial({ color: 0x37372f, metalness: 0.25 })
    );
    boardStand.position.set(6.5, 1.65, 0);
    boardStand.castShadow = true;
    addBoxCollider(6.5, 0, 4.44, 0.30, 'info-board');
    const boardFace = new THREE.Mesh(
        new THREE.PlaneGeometry(4.1, 1.95),
        new THREE.MeshBasicMaterial({ map: createInfoBoardTexture(projectInfo) })
    );
    boardFace.position.set(6.5, 1.65, 0.11);
    const boardBack = boardFace.clone();
    boardBack.rotation.y = Math.PI;
    boardBack.position.set(6.5, 1.65, -0.11);
    boardStand.userData = { type: 'hub', title: 'Papan Informasi Proyek & Dashboard', url: config.dashboardUrl };
    clickableMeshes.push(boardStand);
    hubGroup.add(boardStand, boardFace, boardBack);

    interactables.push({
        type: 'hub',
        id: 'central-hub',
        x: 6.5,
        z: 0,
        radius: 3.4,
        label: 'Papan Informasi Proyek (Buka Dashboard 2D)',
        url: config.dashboardUrl,
    });

    scene.add(hubGroup);

    // 9. Build 7 Division Rooms + Low-Poly AI Agents
    const roomRefs = new Map();
    const animatedAgents = [];

    const STATUS_COLORS = {
        available: 0x34d399,
        working: 0xcaca9b,
        waiting_approval: 0xada385,
        offline: 0x8a8775,
    };

    roomsData.forEach((room, index) => {
        const roomGroup = new THREE.Group();
        const accentHex = new THREE.Color(room.color_hex || '#E0561F');
        const isNorth = room.z < 0;
        const roomW = 8.0;
        const roomD = 7.4;

        // Room floor mat
        const mat = new THREE.Mesh(
            new THREE.BoxGeometry(roomW, 0.08, roomD),
            new THREE.MeshStandardMaterial({ color: 0x1c1b17, roughness: 0.75 })
        );
        mat.position.set(room.x, 0.04, room.z);
        mat.receiveShadow = true;
        mat.userData = { type: 'room', roomSlug: room.slug };
        roomGroup.add(mat);
        clickableMeshes.push(mat);

        // Glowing perimeter strip
        const borderStrip = new THREE.Mesh(
            new THREE.BoxGeometry(roomW + 0.1, 0.09, 0.14),
            new THREE.MeshStandardMaterial({ color: accentHex, emissive: accentHex, emissiveIntensity: 0.55 })
        );
        borderStrip.position.set(room.x, 0.05, room.z + (isNorth ? roomD / 2 : -roomD / 2));
        roomGroup.add(borderStrip);

        // Glass Partition Walls (warm smoked glass + charcoal-brown frames)
        const glassMat = new THREE.MeshPhysicalMaterial({
            color: 0xd6d1c2,
            transparent: true,
            opacity: 0.15,
            roughness: 0.15,
            metalness: 0.1,
        });
        const frameMat = new THREE.MeshStandardMaterial({ color: 0x525247, metalness: 0.3, roughness: 0.45 });

        const sideWallL = new THREE.Mesh(new THREE.BoxGeometry(0.12, 2.3, roomD), glassMat);
        sideWallL.position.set(room.x - roomW / 2, 1.2, room.z);
        const sideWallR = sideWallL.clone();
        sideWallR.position.set(room.x + roomW / 2, 1.2, room.z);
        roomGroup.add(sideWallL, sideWallR);
        addBoxCollider(room.x - roomW / 2, room.z, 0.16, roomD, `wall-${room.slug}-l`);
        addBoxCollider(room.x + roomW / 2, room.z, 0.16, roomD, `wall-${room.slug}-r`);

        // Top partition beam
        const topBeam = new THREE.Mesh(new THREE.BoxGeometry(roomW, 0.18, 0.18), frameMat);
        topBeam.position.set(room.x, 2.45, room.z + (isNorth ? roomD / 2 : -roomD / 2));
        roomGroup.add(topBeam);

        // Floating 3D Room Nameplate Sign (shows lead agent or multi-agent count cleanly)
        const roomAgents = (room.agents && room.agents.length > 0) ? room.agents : (room.agent ? [room.agent] : []);
        const leadAgentName = roomAgents.length > 1
            ? `${roomAgents.length} AI Agent Aktif`
            : (roomAgents[0]?.name || 'AI Agent');
        const signFaceMat = new THREE.MeshBasicMaterial({ map: createSignTexture(room.short_name, leadAgentName, room.color_hex || '#E0561F') });
        const signSideMat = new THREE.MeshStandardMaterial({ color: 0x1b1b18, roughness: 0.5 });
        const signMesh = new THREE.Mesh(
            new THREE.BoxGeometry(4.6, 1.25, 0.12),
            [signSideMat, signSideMat, signSideMat, signSideMat, signFaceMat, signFaceMat]
        );
        signMesh.position.set(room.x, 3.25, room.z + (isNorth ? roomD / 2 : -roomD / 2));
        signMesh.rotation.x = isNorth ? -0.1 : 0.1;
        signMesh.userData = { type: 'room', roomSlug: room.slug };
        roomGroup.add(signMesh);
        clickableMeshes.push(signMesh);

        // Compute clean workstation slots inside room for 1..6 agents flexibly
        const visibleAgents = roomAgents.slice(0, 6);
        const count = visibleAgents.length;
        const slotCoords = [];
        if (count <= 1) {
            slotCoords.push({ ox: 0, oz: isNorth ? -0.9 : 0.9, scale: 1.0 });
        } else if (count === 2) {
            slotCoords.push({ ox: -1.9, oz: isNorth ? -0.9 : 0.9, scale: 0.88 });
            slotCoords.push({ ox: 1.9, oz: isNorth ? -0.9 : 0.9, scale: 0.88 });
        } else if (count === 3) {
            slotCoords.push({ ox: -2.4, oz: isNorth ? -1.1 : 1.1, scale: 0.78 });
            slotCoords.push({ ox: 0.0, oz: isNorth ? -1.1 : 1.1, scale: 0.78 });
            slotCoords.push({ ox: 2.4, oz: isNorth ? -1.1 : 1.1, scale: 0.78 });
        } else {
            // 2 rows inside room for 4-6 agents
            const backOz = isNorth ? -1.85 : 1.85;
            const frontOz = isNorth ? 0.65 : -0.65;
            const cols = count <= 4 ? [-1.85, 1.85] : [-2.4, 0, 2.4];
            let placed = 0;
            for (const oz of [backOz, frontOz]) {
                for (const ox of cols) {
                    if (placed < count) {
                        slotCoords.push({ ox, oz, scale: 0.72 });
                        placed++;
                    }
                }
            }
        }

        const roomAgentVisuals = [];

        visibleAgents.forEach((ag, agIdx) => {
            const slot = slotCoords[agIdx];
            const ax = room.x + slot.ox;
            const deskZ = room.z + slot.oz;
            const agColor = new THREE.Color(ag.avatar_color || room.color_hex || '#E0561F');
            const deskW = 2.75 * slot.scale;
            const deskD = 1.25 * slot.scale;

            const deskTop = new THREE.Mesh(
                new THREE.BoxGeometry(deskW, 0.12, deskD),
                new THREE.MeshStandardMaterial({ color: 0x3d3829, roughness: 0.5, metalness: 0.1 })
            );
            deskTop.position.set(ax, 0.85, deskZ);
            deskTop.castShadow = true;
            deskTop.receiveShadow = true;
            deskTop.userData = { type: 'room', roomSlug: room.slug, agentSlug: ag.slug };
            roomGroup.add(deskTop);
            clickableMeshes.push(deskTop);
            addBoxCollider(ax, deskZ, deskW, deskD, `desk-${ag.slug}`);

            [[-deskW / 2 + 0.12, -deskD / 2 + 0.12], [deskW / 2 - 0.12, -deskD / 2 + 0.12], [-deskW / 2 + 0.12, deskD / 2 - 0.12], [deskW / 2 - 0.12, deskD / 2 - 0.12]].forEach(([lx, lz]) => {
                const leg = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.82, 0.09), frameMat);
                leg.position.set(ax + lx, 0.41, deskZ + lz);
                roomGroup.add(leg);
            });

            // Computer Monitor + Glowing Screen
            const monOffsetZ = isNorth ? 0.22 * slot.scale : -0.22 * slot.scale;
            const monitorStand = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.34, 0.14), frameMat);
            monitorStand.position.set(ax, 1.05, deskZ + monOffsetZ);
            const monitorFrame = new THREE.Mesh(new THREE.BoxGeometry(1.15 * slot.scale, 0.66 * slot.scale, 0.08), new THREE.MeshStandardMaterial({ color: 0x131311 }));
            monitorFrame.position.set(ax, 1.38, deskZ + monOffsetZ);
            monitorFrame.castShadow = true;

            const screenMat = new THREE.MeshStandardMaterial({
                color: agColor,
                emissive: agColor,
                emissiveIntensity: ag.status === 'working' ? 1.05 : 0.4,
                roughness: 0.2,
            });
            const monitorScreen = new THREE.Mesh(new THREE.PlaneGeometry(1.02 * slot.scale, 0.55 * slot.scale), screenMat);
            monitorScreen.position.set(ax, 1.38, deskZ + (isNorth ? monOffsetZ - 0.05 : monOffsetZ + 0.05));
            if (isNorth) monitorScreen.rotation.y = Math.PI;
            monitorFrame.userData = { type: 'room', roomSlug: room.slug, agentSlug: ag.slug };
            clickableMeshes.push(monitorFrame);
            roomGroup.add(monitorStand, monitorFrame, monitorScreen);

            // Working activity halo ring around this agent's desk
            const workRingMat = new THREE.MeshBasicMaterial({
                color: 0xe0561f,
                transparent: true,
                opacity: ag.status === 'working' ? 0.65 : 0.0,
                side: THREE.DoubleSide,
            });
            const workRing = new THREE.Mesh(new THREE.RingGeometry(1.25 * slot.scale, 1.48 * slot.scale, 24), workRingMat);
            workRing.rotation.x = -Math.PI / 2;
            workRing.position.set(ax, 0.1, deskZ);
            roomGroup.add(workRing);

            // Office Chair
            const chairZ = deskZ + (isNorth ? -0.82 * slot.scale : 0.82 * slot.scale);
            const chairSeat = new THREE.Mesh(new THREE.BoxGeometry(0.68 * slot.scale, 0.14, 0.68 * slot.scale), new THREE.MeshStandardMaterial({ color: 0x535146 }));
            chairSeat.position.set(ax, 0.52, chairZ);
            const chairBack = new THREE.Mesh(new THREE.BoxGeometry(0.68 * slot.scale, 0.76 * slot.scale, 0.13), new THREE.MeshStandardMaterial({ color: agColor, roughness: 0.6 }));
            chairBack.position.set(ax, 0.9, chairZ + (isNorth ? -0.28 * slot.scale : 0.28 * slot.scale));
            roomGroup.add(chairSeat, chairBack);
            addBoxCollider(ax, chairZ, Math.max(0.74 * slot.scale, 0.72), Math.max(0.78 * slot.scale, 0.72), `chair-agent-${ag.slug}`);

            // Low-Poly AI Agent Character
            const agentGroup = new THREE.Group();
            const torso = new THREE.Mesh(
                new THREE.CylinderGeometry(0.24, 0.32, 0.82, 8),
                new THREE.MeshStandardMaterial({ color: agColor, roughness: 0.45 })
            );
            torso.position.y = 0.92;
            torso.castShadow = true;

            const head = new THREE.Mesh(
                new THREE.SphereGeometry(0.26, 12, 12),
                new THREE.MeshStandardMaterial({ color: 0xf5f4f0, roughness: 0.4 })
            );
            head.position.y = 1.56;
            head.castShadow = true;

            const visor = new THREE.Mesh(
                new THREE.BoxGeometry(0.36, 0.11, 0.14),
                new THREE.MeshStandardMaterial({ color: 0x131311, emissive: agColor, emissiveIntensity: 0.6 })
            );
            visor.position.set(0, 1.58, isNorth ? 0.21 : -0.21);

            const armMat = new THREE.MeshStandardMaterial({ color: agColor, roughness: 0.5 });
            const leftArm = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.48, 0.13), armMat);
            leftArm.position.set(-0.33, 0.98, isNorth ? 0.18 : -0.18);
            leftArm.rotation.x = isNorth ? -0.9 : 0.9;
            const rightArm = leftArm.clone();
            rightArm.position.x = 0.33;

            const initStatus = ag.status || 'available';
            const statusOrbMat = new THREE.MeshStandardMaterial({
                color: STATUS_COLORS[initStatus] || 0x34d399,
                emissive: STATUS_COLORS[initStatus] || 0x34d399,
                emissiveIntensity: 0.9,
            });
            const statusOrb = new THREE.Mesh(new THREE.OctahedronGeometry(0.16, 0), statusOrbMat);
            statusOrb.position.y = 2.18;

            agentGroup.add(torso, head, visor, leftArm, rightArm, statusOrb);
            agentGroup.position.set(ax, 0.05, chairZ + (isNorth ? 0.08 : -0.08));
            agentGroup.traverse(obj => {
                if (obj.isMesh) obj.userData = { type: 'room', roomSlug: room.slug, agentSlug: ag.slug };
            });
            clickableMeshes.push(torso, head);
            roomGroup.add(agentGroup);

            const agVisual = {
                agentSlug: ag.slug,
                agentGroup,
                leftArm,
                rightArm,
                statusOrb,
                statusOrbMat,
                screenMat,
                workRing,
                workRingMat,
                phase: index * 1.1 + agIdx * 0.7,
                status: initStatus,
            };
            roomAgentVisuals.push(agVisual);
            animatedAgents.push(agVisual);
        });

        // Corner decor plant inside room
        const miniPlantX = room.x + 3.25;
        const miniPlantZ = room.z + (isNorth ? -2.8 : 2.8);
        const miniPot = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.18, 0.38, 8), new THREE.MeshStandardMaterial({ color: 0x873312 }));
        miniPot.position.set(miniPlantX, 0.22, miniPlantZ);
        const miniLeaf = new THREE.Mesh(new THREE.DodecahedronGeometry(0.32, 0), new THREE.MeshStandardMaterial({ color: 0x868646 }));
        miniLeaf.position.set(miniPlantX, 0.62, miniPlantZ);
        roomGroup.add(miniPot, miniLeaf);
        addCircleCollider(miniPlantX, miniPlantZ, 0.38, `plant-${room.slug}`);

        // Door interaction marker pad
        const doorZ = room.z + (isNorth ? roomD / 2 + 0.6 : -roomD / 2 - 0.6);
        const doorPad = new THREE.Mesh(
            new THREE.CircleGeometry(0.65, 20),
            new THREE.MeshBasicMaterial({ color: accentHex, transparent: true, opacity: 0.35 })
        );
        doorPad.rotation.x = -Math.PI / 2;
        doorPad.position.set(room.x, 0.06, doorZ);
        doorPad.userData = { type: 'room', roomSlug: room.slug };
        roomGroup.add(doorPad);
        clickableMeshes.push(doorPad);

        scene.add(roomGroup);

        const ref = {
            room,
            roomGroup,
            agentVisuals: roomAgentVisuals,
            doorX: room.x,
            doorZ,
        };
        roomRefs.set(room.slug, ref);

        interactables.push({
            type: 'room',
            id: room.slug,
            x: room.x,
            z: doorZ,
            radius: 3.1,
            label: `${room.room_label} (${leadAgentName})`,
            room,
        });
    });

    // 10. Player Virtual Avatar (WASD / Arrow Keys)
    const player = new THREE.Group();
    const playerBody = new THREE.Mesh(
        new THREE.CylinderGeometry(0.28, 0.35, 0.95, 10),
        new THREE.MeshStandardMaterial({ color: 0xe0561f, roughness: 0.38 })
    );
    playerBody.position.y = 0.85;
    playerBody.castShadow = true;

    const playerJacketTrim = new THREE.Mesh(
        new THREE.BoxGeometry(0.18, 0.72, 0.56),
        new THREE.MeshStandardMaterial({ color: 0xf6f6ee })
    );
    playerJacketTrim.position.y = 0.88;

    const playerHead = new THREE.Mesh(
        new THREE.SphereGeometry(0.28, 12, 12),
        new THREE.MeshStandardMaterial({ color: 0xebe8e0, roughness: 0.5 })
    );
    playerHead.position.y = 1.58;
    playerHead.castShadow = true;

    const playerRing = new THREE.Mesh(
        new THREE.RingGeometry(0.48, 0.64, 24),
        new THREE.MeshBasicMaterial({ color: 0xe7774b, transparent: true, opacity: 0.78, side: THREE.DoubleSide })
    );
    playerRing.rotation.x = -Math.PI / 2;
    playerRing.position.y = 0.08;

    player.add(playerBody, playerJacketTrim, playerHead, playerRing);
    player.position.set(0, 0, 0.4);
    scene.add(player);

    // 11. Keyboard Movement, First-Person POV & Interaction State
    const keys = { w: false, a: false, s: false, d: false, up: false, down: false, left: false, right: false };
    let cameraMode = 'isometric'; // 'isometric' | 'first_person' | 'follow' | 'top'
    let fpYaw = Math.PI; // Facing North (-Z) toward Strategy/Content/Visual/Community
    let fpPitch = -0.05;
    let fpWalkPhase = 0;
    let isLookingDrag = false;
    let lastPointerPos = { x: 0, y: 0 };
    let cameraTargetGoal = null;
    let cameraPosGoal = null;
    let nearestInteractable = null;

    window.addEventListener('keydown', (e) => {
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
        const k = e.key.toLowerCase();

        if (e.key === 'Escape') {
            if (cameraMode === 'first_person') {
                setCameraView('isometric');
            }
            return;
        }

        const isWasd = k === 'w' || k === 'a' || k === 's' || k === 'd';
        if (k === 'w') keys.w = true;
        if (k === 'a') keys.a = true;
        if (k === 's') keys.s = true;
        if (k === 'd') keys.d = true;
        if (e.key === 'ArrowUp') { keys.up = true; e.preventDefault(); }
        if (e.key === 'ArrowDown') { keys.down = true; e.preventDefault(); }
        if (e.key === 'ArrowLeft') { keys.left = true; e.preventDefault(); }
        if (e.key === 'ArrowRight') { keys.right = true; e.preventDefault(); }

        // Automatically enter First-Person POV when pressing WASD to walk
        if (isWasd && cameraMode !== 'first_person') {
            setCameraView('first_person');
        }

        if (k === 'e' || e.key === 'Enter') {
            if (nearestInteractable) {
                triggerInteraction(nearestInteractable);
            }
        }
    });

    window.addEventListener('keyup', (e) => {
        const k = e.key.toLowerCase();
        if (k === 'w') keys.w = false;
        if (k === 'a') keys.a = false;
        if (k === 's') keys.s = false;
        if (k === 'd') keys.d = false;
        if (e.key === 'ArrowUp') keys.up = false;
        if (e.key === 'ArrowDown') keys.down = false;
        if (e.key === 'ArrowLeft') keys.left = false;
        if (e.key === 'ArrowRight') keys.right = false;
    });

    function triggerInteraction(target) {
        if (target.type === 'room') {
            config.onSelectRoom?.(target.room);
        } else if (target.type === 'hub' && target.url) {
            window.location.href = target.url;
        }
    }

    // 12. Direct Raycasting Click, Hover Cursor & First-Person Mouse Look
    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();
    let pointerDownPos = { x: 0, y: 0 };

    renderer.domElement.addEventListener('pointerdown', (e) => {
        pointerDownPos = { x: e.clientX, y: e.clientY };
        lastPointerPos = { x: e.clientX, y: e.clientY };
        if (cameraMode === 'first_person') {
            isLookingDrag = true;
            renderer.domElement.style.cursor = 'grabbing';
        } else {
            cameraTargetGoal = null;
            cameraPosGoal = null;
        }
    });

    window.addEventListener('pointerup', () => {
        isLookingDrag = false;
    });

    renderer.domElement.addEventListener('pointermove', (e) => {
        if (cameraMode === 'first_person' && isLookingDrag) {
            const dx = e.clientX - lastPointerPos.x;
            const dy = e.clientY - lastPointerPos.y;
            lastPointerPos = { x: e.clientX, y: e.clientY };
            fpYaw -= dx * 0.0045;
            fpPitch = THREE.MathUtils.clamp(fpPitch - dy * 0.0035, -0.55, 0.45);
            return;
        }

        const rect = renderer.domElement.getBoundingClientRect();
        pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);
        const hits = raycaster.intersectObjects(clickableMeshes, false);
        renderer.domElement.style.cursor = hits.length > 0 ? 'pointer' : 'grab';
    });

    renderer.domElement.addEventListener('pointerup', (e) => {
        const dx = Math.abs(e.clientX - pointerDownPos.x);
        const dy = Math.abs(e.clientY - pointerDownPos.y);
        if (dx > 6 || dy > 6) return; // Dragged camera / looked around, not a click

        const rect = renderer.domElement.getBoundingClientRect();
        pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);
        const hits = raycaster.intersectObjects(clickableMeshes, false);

        if (hits.length > 0) {
            const meta = hits[0].object.userData;
            if (meta?.type === 'room' && meta.roomSlug) {
                focusRoom(meta.roomSlug, true, meta.agentSlug || null);
            } else if (meta?.type === 'hub' && meta.url) {
                window.location.href = meta.url;
            }
        }
    });

    // 13. Public Controller API (Focus Room, Camera Presets + First-Person POV, Live Status Refresh)
    function focusRoom(slug, openDrawer = true, preferredAgentSlug = null) {
        const ref = roomRefs.get(slug);
        if (!ref) return;
        const safeDoor = resolveCollision(ref.doorX, ref.doorZ, PLAYER_RADIUS);
        player.position.set(safeDoor.x, 0, safeDoor.z);

        if (cameraMode === 'first_person') {
            // Stand outside doorway facing straight into the room & AI Agent without clipping through walls
            fpYaw = Math.atan2(ref.room.x - safeDoor.x, ref.room.z - safeDoor.z);
            fpPitch = -0.06;
            camera.position.set(safeDoor.x, 1.68, safeDoor.z);
        } else {
            cameraMode = 'isometric';
            controls.enabled = true;
            player.visible = true;
            const zOffset = ref.room.z < 0 ? 11.5 : 12.5;
            cameraTargetGoal = new THREE.Vector3(ref.room.x, 1.0, ref.room.z);
            cameraPosGoal = new THREE.Vector3(ref.room.x + 2.5, 11.5, ref.room.z + zOffset);
            config.onCameraModeChange?.('isometric');
        }

        if (openDrawer) {
            config.onSelectRoom?.(ref.room, preferredAgentSlug);
        }
    }

    function setCameraView(mode) {
        cameraMode = mode;

        if (mode === 'first_person') {
            controls.enabled = false;
            player.visible = false;
            cameraTargetGoal = null;
            cameraPosGoal = null;
            fpPitch = -0.05;
        } else {
            controls.enabled = true;
            player.visible = true;
            isLookingDrag = false;
            if (mode === 'isometric') {
                cameraTargetGoal = new THREE.Vector3(2.0, 0.5, 0);
                cameraPosGoal = new THREE.Vector3(-2, 26, 34);
            } else if (mode === 'top') {
                cameraTargetGoal = new THREE.Vector3(0, 0, 0);
                cameraPosGoal = new THREE.Vector3(0, 36, 4);
            } else if (mode === 'follow') {
                cameraTargetGoal = null;
                cameraPosGoal = null;
            }
        }

        config.onCameraModeChange?.(mode);
    }

    function updateLiveRooms(updatedRooms) {
        updatedRooms.forEach((r) => {
            const ref = roomRefs.get(r.slug);
            if (!ref) return;
            ref.room = r;
            const bySlug = new Map((r.agents || []).map(a => [a.slug, a]));
            (ref.agentVisuals || []).forEach((av) => {
                const liveAg = bySlug.get(av.agentSlug);
                if (!liveAg) return;
                av.status = liveAg.status;
                const col = STATUS_COLORS[liveAg.status] || 0x34d399;
                av.statusOrbMat.color.setHex(col);
                av.statusOrbMat.emissive.setHex(col);
                av.screenMat.emissiveIntensity = liveAg.status === 'working' ? 1.1 : 0.4;
                av.workRingMat.opacity = liveAg.status === 'working' ? 0.65 : 0.0;
            });
        });
    }

    // 14. Resize Observer
    function handleResize() {
        if (!container.clientWidth || !container.clientHeight) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    }
    window.addEventListener('resize', handleResize);

    // 15. Main Animation Loop
    const clock = new THREE.Clock();
    const moveVec = new THREE.Vector3();
    const fpDesiredPos = new THREE.Vector3();
    const fpLookAt = new THREE.Vector3();

    function animate() {
        requestAnimationFrame(animate);
        const dt = Math.min(clock.getDelta(), 0.05);
        const elapsed = clock.getElapsedTime();

        // Smooth FOV transition (62 deg immersive First-Person vs 42 deg Isometric)
        const targetFov = cameraMode === 'first_person' ? 62 : 42;
        if (Math.abs(camera.fov - targetFov) > 0.1) {
            camera.fov = THREE.MathUtils.lerp(camera.fov, targetFov, 0.12);
            camera.updateProjectionMatrix();
        }

        if (cameraMode === 'first_person') {
            // ArrowLeft / ArrowRight turn head smoothly for keyboard-only navigation
            const turnSpeed = 2.1;
            if (keys.left) fpYaw += turnSpeed * dt;
            if (keys.right) fpYaw -= turnSpeed * dt;

            // Compute forward & right vectors from current look direction (fpYaw)
            const forwardX = Math.sin(fpYaw);
            const forwardZ = Math.cos(fpYaw);
            const rightX = -Math.cos(fpYaw);
            const rightZ = Math.sin(fpYaw);

            let fwdInput = 0;
            let strafeInput = 0;
            if (keys.w || keys.up) fwdInput += 1;
            if (keys.s || keys.down) fwdInput -= 1;
            if (keys.d) strafeInput += 1;
            if (keys.a) strafeInput -= 1;

            moveVec.set(
                forwardX * fwdInput + rightX * strafeInput,
                0,
                forwardZ * fwdInput + rightZ * strafeInput
            );

            const wantsMove = moveVec.lengthSq() > 0;
            let didMove = false;
            if (wantsMove) {
                moveVec.normalize();
                const speed = 7.4;
                didMove = movePlayerWithCollision(moveVec.x * speed * dt, moveVec.z * speed * dt);
                if (didMove) {
                    fpWalkPhase += dt * 11;
                }
            }
            player.rotation.y = fpYaw;

            // Eye-level camera with subtle walking head-bob and corner-clip protection
            const bobY = didMove ? Math.sin(fpWalkPhase) * 0.045 : Math.sin(elapsed * 1.8) * 0.008;
            fpDesiredPos.set(player.position.x, 1.68 + bobY, player.position.z);
            camera.position.lerp(fpDesiredPos, camera.position.y < 2.8 ? 0.36 : 0.22);
            if (camera.position.y < 2.8) {
                const safeCam = resolveCollision(camera.position.x, camera.position.z, 0.34);
                camera.position.x = safeCam.x;
                camera.position.z = safeCam.z;
            }

            const cosPitch = Math.cos(fpPitch);
            fpLookAt.set(
                camera.position.x + Math.sin(fpYaw) * cosPitch * 6,
                camera.position.y + Math.sin(fpPitch) * 6,
                camera.position.z + Math.cos(fpYaw) * cosPitch * 6
            );
            camera.lookAt(fpLookAt);
        } else {
            // Isometric / Top / Follow Player Movement (Arrows)
            moveVec.set(0, 0, 0);
            if (keys.up) moveVec.z -= 1;
            if (keys.down) moveVec.z += 1;
            if (keys.left) moveVec.x -= 1;
            if (keys.right) moveVec.x += 1;

            if (moveVec.lengthSq() > 0) {
                moveVec.normalize();
                const speed = 7.8;
                movePlayerWithCollision(moveVec.x * speed * dt, moveVec.z * speed * dt);
                player.rotation.y = Math.atan2(moveVec.x, moveVec.z);
                fpYaw = player.rotation.y;
                playerBody.position.y = 0.85 + Math.abs(Math.sin(elapsed * 12)) * 0.08;
                playerHead.position.y = 1.58 + Math.abs(Math.sin(elapsed * 12)) * 0.08;
                cameraTargetGoal = null;
                cameraPosGoal = null;
            } else {
                playerBody.position.y = 0.85 + Math.sin(elapsed * 2.5) * 0.02;
                playerHead.position.y = 1.58 + Math.sin(elapsed * 2.5) * 0.02;
            }

            if (cameraMode === 'follow') {
                const desiredTarget = new THREE.Vector3(player.position.x, 1.0, player.position.z);
                const desiredPos = new THREE.Vector3(player.position.x, 11.5, player.position.z + 12.5);
                controls.target.lerp(desiredTarget, 0.08);
                camera.position.lerp(desiredPos, 0.08);
            } else if (cameraTargetGoal && cameraPosGoal) {
                controls.target.lerp(cameraTargetGoal, 0.08);
                camera.position.lerp(cameraPosGoal, 0.08);
                if (camera.position.distanceTo(cameraPosGoal) < 0.25) {
                    cameraTargetGoal = null;
                    cameraPosGoal = null;
                }
            }

            controls.update();
        }

        // Animate 7 AI Agents (Idle breathing + Typing/Working pulse + Status Orb rotation)
        animatedAgents.forEach((ref) => {
            ref.statusOrb.rotation.y = elapsed * 1.6 + ref.phase;
            ref.statusOrb.position.y = 2.25 + Math.sin(elapsed * 3.0 + ref.phase) * 0.07;

            if (ref.status === 'working') {
                ref.leftArm.rotation.x = -0.9 + Math.sin(elapsed * 15 + ref.phase) * 0.22;
                ref.rightArm.rotation.x = -0.9 + Math.cos(elapsed * 15 + ref.phase) * 0.22;
                ref.workRing.rotation.z = elapsed * 1.5;
                ref.screenMat.emissiveIntensity = 0.85 + Math.sin(elapsed * 8) * 0.35;
            } else {
                ref.agentGroup.position.y = 0.05 + Math.sin(elapsed * 2.0 + ref.phase) * 0.03;
            }
        });

        // Proximity Check for HUD Interaction Prompt
        let closest = null;
        let closestDist = Infinity;
        for (const item of interactables) {
            const d = Math.hypot(player.position.x - item.x, player.position.z - item.z);
            if (d <= item.radius && d < closestDist) {
                closest = item;
                closestDist = d;
            }
        }
        if (closest !== nearestInteractable) {
            nearestInteractable = closest;
            config.onProximityChange?.(closest);
        }

        renderer.render(scene, camera);
    }

    animate();

    return {
        focusRoom,
        setCameraView,
        getCameraMode: () => cameraMode,
        getPlayerPosition: () => ({ x: player.position.x, z: player.position.z }),
        getColliderCount: () => solidColliders.length,
        toggleFirstPerson: () => setCameraView(cameraMode === 'first_person' ? 'isometric' : 'first_person'),
        updateLiveRooms,
        interactCurrent: () => nearestInteractable && triggerInteraction(nearestInteractable),
        zoomBy: (delta) => {
            if (cameraMode === 'first_person') return;
            const dir = new THREE.Vector3().subVectors(camera.position, controls.target);
            const len = THREE.MathUtils.clamp(dir.length() + delta, 8, 46);
            dir.setLength(len);
            camera.position.copy(controls.target).add(dir);
        },
    };
}

<?php

return [
    'name' => 'Tervanos',
    'domain' => 'tervanos.net',
    'url' => 'https://tervanos.net',
    'niche' => 'Computer Vision, Visual Inspection & Quality Assurance',
    'industry' => 'Computer Vision / Industrial Automation',
    'tagline' => 'Centralized visual inspection and quality assurance management for industrial manufacturing.',
    'founder' => 'Vithurshan Elankovan',
    'founded_date' => '11 December 2023',
    'email' => 'hello@tervanos.net',
    'legal' => [
        'sri_lanka' => 'Tervanos (PVT) LTD',
        'usa' => 'Tervanos LLC',
    ],
    'offices' => [
        [
            'key' => 'sri_lanka',
            'city' => 'Kandy',
            'country' => 'Sri Lanka',
            'legal_name' => 'Tervanos (PVT) LTD',
            'role' => 'Engineering & Operations · since 2023',
            'address_line_1' => 'No. 53, 2nd Floor, Peradeniya Road',
            'address_line_2' => 'Kandy, Sri Lanka.',
            'phone' => '+94 81 223 5916',
            'phone_href' => '+94812235916',
            'timezone' => 'IST, UTC+5:30',
            'coords' => '7.2896° N, 80.6258° E',
            'teams' => 'Platform engineering, QA systems, APAC support',
            'image' => 'assets/images/tervanos/office-kandy.jpg',
            'image_alt' => 'Tervanos engineering studio office in Kandy, Sri Lanka overlooking green hills',
        ],
        [
            'key' => 'usa',
            'city' => 'New York',
            'country' => 'United States',
            'legal_name' => 'Tervanos LLC',
            'role' => 'North America & Enterprise · since 2023',
            'address_line_1' => '150 East 42nd Street, Suite 1200',
            'address_line_2' => 'New York, NY 10017, United States.',
            'phone' => '+1 212-555-0183',
            'phone_href' => '+12125550183',
            'timezone' => 'EST / EDT, UTC−5',
            'coords' => '40.7517° N, 73.9755° W',
            'teams' => 'Enterprise solutions, partnerships, Americas sales',
            'image' => 'assets/images/tervanos/office-ny.jpg',
            'image_alt' => 'Tervanos corporate technology office in Midtown Manhattan, New York',
        ],
    ],
    'modules' => [
        [
            'num' => '01',
            'slug' => 'stations',
            'title' => 'Facility & Inspection Station Management',
            'short' => 'Facility & Stations',
            'subtitle' => 'Facilities, lines, equipment, and teams',
            'icon' => 'ri-building-4-line',
            'description' => 'Register manufacturing facilities, production lines, inspection stations, and camera or optical equipment with assigned operators and live operational status.',
            'capabilities' => [
                'Register and organize multiple facilities and production lines',
                'Maintain inspection station profiles and equipment specifications',
                'Assign responsible inspectors, supervisors, and operational statuses',
            ],
            'entities' => ['facilities', 'production_lines', 'inspection_stations', 'equipment'],
        ],
        [
            'num' => '02',
            'slug' => 'jobs',
            'title' => 'Inspection Job Management',
            'short' => 'Inspection Jobs',
            'subtitle' => 'Products, batches, dates, and stages',
            'icon' => 'ri-clipboard-line',
            'description' => 'Create structured inspection jobs linked to products, production batches, and designated stations while tracking stage progression and assigned inspectors.',
            'capabilities' => [
                'Create, schedule, and track inspection jobs across shifts',
                'Associate jobs directly with SKUs, production batches, and stations',
                'Record inspection timestamps, workflow stages, and inspector assignments',
            ],
            'entities' => ['products', 'batches', 'inspection_jobs', 'assignments'],
        ],
        [
            'num' => '03',
            'slug' => 'evidence',
            'title' => 'Visual Evidence Management',
            'short' => 'Visual Evidence',
            'subtitle' => 'Images and videos with full context',
            'icon' => 'ri-image-2-line',
            'description' => 'Upload and organize high-resolution inspection images and video files with immutable timestamps, file metadata, and exact product, batch, and station references.',
            'capabilities' => [
                'Structured image and video evidence uploads for every job',
                'Automatic capture of timestamps, file sizes, and inspection references',
                'Indexed browsing by product, production batch, and inspection station',
            ],
            'entities' => ['media_assets', 'inspection_references'],
        ],
        [
            'num' => '04',
            'slug' => 'defects',
            'title' => 'Defect & Classification Management',
            'short' => 'Defect Records',
            'subtitle' => 'Categories, severity, and notes',
            'icon' => 'ri-error-warning-line',
            'description' => 'Standardize defect taxonomy with configurable categories and severity levels, allowing inspectors to log observations and notes tied directly to visual evidence.',
            'capabilities' => [
                'Maintain standardized defect categories and severity thresholds',
                'Log inspector-entered defect classifications and technical notes',
                'Bind every defect observation to its parent job and evidence file',
            ],
            'entities' => ['defect_categories', 'defect_observations'],
        ],
        [
            'num' => '05',
            'slug' => 'dispositions',
            'title' => 'Quality Review & Disposition',
            'short' => 'Quality Dispositions',
            'subtitle' => 'Pass, fail, rework, and review',
            'icon' => 'ri-checkbox-circle-line',
            'description' => 'Document authoritative quality decisions — Pass, Fail, Rework, or Review — alongside reviewer comments, approval histories, and corrective action records.',
            'capabilities' => [
                'Record structured Pass, Fail, Rework, and Review dispositions',
                'Preserve reviewer commentary and chronological approval histories',
                'Track corrective action records and verification follow-ups',
            ],
            'entities' => ['inspection_results', 'review_decisions', 'corrective_actions'],
        ],
        [
            'num' => '06',
            'slug' => 'reporting',
            'title' => 'Reporting & Administration',
            'short' => 'Quality Reporting',
            'subtitle' => 'Dashboards, statistics, and RBAC',
            'icon' => 'ri-bar-chart-box-line',
            'description' => 'Generate structured quality inspection reports, analyze defect category summaries and station volumes, and enforce role-based access control across teams.',
            'capabilities' => [
                'Generate exportable quality inspection and batch audit reports',
                'Summarize defect distributions, volumes, and disposition rates',
                'Manage users, roles, permissions, and immutable audit logs',
            ],
            'entities' => ['users', 'roles', 'audit_logs', 'reports'],
        ],
    ],
    'nvidia_stack' => [
        [
            'name' => 'NVIDIA Metropolis',
            'short' => 'Mt',
            'icon' => 'ri-eye-2-line',
            'category' => 'Visual AI Ecosystem',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'Visual AI application ecosystem explored for future end-to-end industrial inspection pipelines and multi-camera facility coordination.',
        ],
        [
            'name' => 'NVIDIA DeepStream',
            'short' => 'Ds',
            'icon' => 'ri-film-line',
            'category' => 'Video Analytics',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'Streaming video analytics framework considered for future multi-stream camera ingestion and high-throughput line inspection workflows.',
        ],
        [
            'name' => 'NVIDIA TAO Toolkit',
            'short' => 'TAO',
            'icon' => 'ri-sliders-line',
            'category' => 'Model Optimization',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'AI model development and transfer-learning toolkit earmarked for future domain-specific defect classification and training efficiency.',
        ],
        [
            'name' => 'TensorRT',
            'short' => 'TRT',
            'icon' => 'ri-speed-up-line',
            'category' => 'Inference Acceleration',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'Optimized AI inference runtime evaluated for future low-latency defect scoring and quantized vision model execution.',
        ],
        [
            'name' => 'NVIDIA Triton',
            'short' => 'Tr',
            'icon' => 'ri-server-line',
            'category' => 'Model Serving',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'Model inference serving server targeted for future centralized vision model deployment, versioning, and multi-station orchestration.',
        ],
        [
            'name' => 'NVIDIA Jetson',
            'short' => 'Jt',
            'icon' => 'ri-cpu-line',
            'category' => 'Edge AI Computing',
            'status' => 'Proposed CV Roadmap',
            'summary' => 'Compact edge AI computing platform considered for future on-station visual inference adjacent to manufacturing equipment.',
        ],
    ],
    'core_stack' => [
        [
            'name' => 'Laravel PHP',
            'icon' => 'ri-code-s-slash-line',
            'category' => 'Application Layer',
            'status' => 'Active Core',
        ],
        [
            'name' => 'SQL Database',
            'icon' => 'ri-database-2-line',
            'category' => 'Structured Storage',
            'status' => 'Active Core',
        ],
        [
            'name' => 'Media Storage',
            'icon' => 'ri-folder-image-line',
            'category' => 'Image & Video Assets',
            'status' => 'Active Core',
        ],
        [
            'name' => 'Role Permissions',
            'icon' => 'ri-shield-user-line',
            'category' => 'Access Control',
            'status' => 'Active Core',
        ],
        [
            'name' => 'Audit Logs',
            'icon' => 'ri-history-line',
            'category' => 'Traceability',
            'status' => 'Active Core',
        ],
        [
            'name' => 'Reporting Engine',
            'icon' => 'ri-file-chart-line',
            'category' => 'Quality Analytics',
            'status' => 'Active Core',
        ],
    ],
    'plans' => [
        [
            'slug' => 'starter',
            'name' => 'Starter',
            'amount_cents' => 14900,
            'price' => '$149',
            'unit' => 'per month',
            'badge' => null,
            'featured' => false,
            'description' => 'For single-site manufacturing teams centralizing manual visual inspection logs and evidence.',
            'cta_label' => 'Subscribe to Starter',
            'features' => [
                'Up to 5 registered inspection stations',
                '10 QA inspector and supervisor seats',
                'Structured image & video evidence library',
                'Defect categories & severity classification',
                'Pass, Fail, Rework & Review dispositions',
                'Standard quality inspection summary reports',
            ],
        ],
        [
            'slug' => 'professional',
            'name' => 'Professional',
            'amount_cents' => 44900,
            'price' => '$449',
            'unit' => 'per month',
            'badge' => 'Most teams choose this',
            'featured' => true,
            'description' => 'For growing quality operations requiring expanded media retention, trend analytics, and audit exports.',
            'cta_label' => 'Subscribe to Professional',
            'features' => [
                'Up to 25 inspection stations across lines',
                'Expanded team seats with role permissions',
                'Higher-capacity image & video evidence storage',
                'Expanded defect trend & station quality reporting',
                'Corrective action tracking & approval histories',
                'Batch-level audit logs and CSV/PDF exports',
            ],
        ],
        [
            'slug' => 'enterprise',
            'name' => 'Enterprise',
            'amount_cents' => 129900,
            'price' => '$1,299',
            'unit' => 'per month',
            'badge' => null,
            'featured' => false,
            'description' => 'For multi-plant organizations needing cross-facility governance, granular RBAC, and future CV readiness.',
            'cta_label' => 'Subscribe to Enterprise',
            'features' => [
                'Multi-facility & unlimited production lines',
                'Granular role permissions & governance controls',
                'Dedicated evidence storage & retention policies',
                'Custom quality report templates & executive views',
                'Architecture alignment for future NVIDIA CV layer',
                'Dedicated onboarding & enterprise SLA support',
            ],
        ],
    ],
    'faqs' => [
        [
            'category' => 'Platform',
            'q' => 'What problem does Tervanos solve for manufacturing teams?',
            'a' => 'Industrial quality teams often scatter inspection images, defect notes, production batch IDs, and pass/fail decisions across spreadsheets and folders. Tervanos centralizes stations, inspection jobs, visual evidence, defect records, and review decisions inside one auditable Laravel and SQL platform.',
        ],
        [
            'category' => 'Scope',
            'q' => 'Does the initial release include automated AI defect detection or real-time camera rejection?',
            'a' => 'No. The initial Tervanos release focuses strictly on inspection station management, job workflows, uploaded image and video evidence, inspector-entered defect classifications, quality review dispositions, and reporting. Automated defect detection, real-time camera inference, edge-device deployment, and automated rejection remain outside the initial implementation scope.',
        ],
        [
            'category' => 'Technology',
            'q' => 'How do NVIDIA Metropolis, DeepStream, TAO Toolkit, TensorRT, Triton, and Jetson fit into Tervanos?',
            'a' => 'Those six NVIDIA technologies form the proposed computer vision showcase and future roadmap layer. They may be evaluated in later phases for automated visual inspection, streaming video analytics, model optimization, and edge inference — while the core platform runs cleanly on Laravel, SQL, and managed media storage today.',
        ],
        [
            'category' => 'Operations',
            'q' => 'What types of visual evidence can inspectors upload and organize?',
            'a' => 'Teams can upload inspection images and video files with timestamps, file metadata, and direct references to the corresponding product, production batch, inspection station, and inspection job.',
        ],
        [
            'category' => 'Governance',
            'q' => 'Which quality disposition states and audit records are supported?',
            'a' => 'Reviewers can record Pass, Fail, Rework, and Review decisions complete with reviewer commentary, chronological approval histories, and corrective action records when applicable. Every action is tied to user roles and audit logs.',
        ],
        [
            'category' => 'Pricing',
            'q' => 'How is Tervanos licensed for factories and quality teams?',
            'a' => 'Monetization is structured around subscription tiers based on inspection stations, user seats, and media storage. Professional plans expand quality reporting, while Enterprise packages add multi-facility management and advanced permission governance.',
        ],
    ],
    'ter_x1' => [
        'name' => 'Ter X.1',
        'tagline' => 'Visual defect inspection powered by free NVIDIA SDKs.',
        'version' => 'v1.0 Demo Architecture',
        'pipeline' => [
            ['num' => '01', 'stage' => 'Capture', 'sdk' => 'DeepStream SDK', 'summary' => 'Multi-camera RTSP, USB3, and GigE Vision ingestion with zero-copy GPU buffers.'],
            ['num' => '02', 'stage' => 'Pre-Process', 'sdk' => 'CV-CUDA', 'summary' => 'GPU-accelerated resize, normalization, color conversion, and lens distortion correction.'],
            ['num' => '03', 'stage' => 'Fine-Tune', 'sdk' => 'TAO Toolkit', 'summary' => 'Transfer-learning training and pruning on labeled manufacturing defect frames.'],
            ['num' => '04', 'stage' => 'Optimize', 'sdk' => 'TensorRT', 'summary' => 'FP16/INT8 layer fusion and engine calibration for single-digit millisecond inference.'],
            ['num' => '05', 'stage' => 'Serve', 'sdk' => 'Triton Server', 'summary' => 'Dynamic batching and concurrent gRPC/HTTP inference across inspection stations.'],
            ['num' => '06', 'stage' => 'Edge Deploy', 'sdk' => 'Metropolis & JetPack', 'summary' => 'Containerized edge pipelines on Jetson Orin or on-prem L4 servers with telemetry.'],
        ],
        'sdks' => [
            [
                'name' => 'NVIDIA DeepStream SDK',
                'icon' => 'ri-film-line',
                'license' => 'Free SDK License',
                'role' => 'Streaming Video Analytics',
                'hardware' => 'Jetson Orin · L4 · T4 · A10G',
                'summary' => 'GStreamer-based pipeline ingesting live industrial camera streams, decoding frames in hardware, and passing batched GPU tensors directly to inference.',
            ],
            [
                'name' => 'NVIDIA CV-CUDA',
                'icon' => 'ri-crop-2-line',
                'license' => 'Open Source · Apache-2.0',
                'role' => 'GPU Image Pre/Post-Processing',
                'hardware' => 'CUDA-Capable GPUs',
                'summary' => 'Replaces slow CPU OpenCV transforms with fused GPU kernels for cropping, ROI extraction, tiling, and bounding-box post-processing.',
            ],
            [
                'name' => 'NVIDIA TAO Toolkit',
                'icon' => 'ri-sliders-line',
                'license' => 'Free Developer Toolkit',
                'role' => 'Defect Model Training & Pruning',
                'hardware' => 'Workstation / Cloud GPU',
                'summary' => 'Adapts pretrained object detection and anomaly segmentation models to PCB solder joints, anodized scratches, and fastener checks with small datasets.',
            ],
            [
                'name' => 'NVIDIA TensorRT',
                'icon' => 'ri-speed-up-line',
                'license' => 'Free SDK License',
                'role' => 'Low-Latency Inference Engine',
                'hardware' => 'Jetson · L4 · RTX · Data Center',
                'summary' => 'Compiles ONNX models into calibrated FP16/INT8 runtime engines tailored to the target GPU SM architecture for deterministic line-speed latency.',
            ],
            [
                'name' => 'NVIDIA Triton Inference Server',
                'icon' => 'ri-server-line',
                'license' => 'Open Source · BSD-3',
                'role' => 'Multi-Station Model Serving',
                'hardware' => 'On-Prem · Docker · Kubernetes',
                'summary' => 'Serves multiple inspection models concurrently over gRPC/HTTP with dynamic batching, model versioning, and Prometheus latency metrics.',
            ],
            [
                'name' => 'NVIDIA Metropolis & JetPack',
                'icon' => 'ri-cpu-line',
                'license' => 'Free Developer Stack',
                'role' => 'Edge Runtime & Orchestration',
                'hardware' => 'Jetson Orin Nano / AGX Orin',
                'summary' => 'Bundles Linux for Tegra, CUDA, cuDNN, TensorRT, and Metropolis reference microservices into reproducible station-side containers.',
            ],
        ],
        'hardware' => [
            ['profile' => 'Jetson Orin Nano (8 GB)', 'precision' => 'FP16', 'latency' => '7.8 ms / frame', 'streams' => '1–2 cameras @ 30 FPS', 'fit' => 'Single-station bench QC'],
            ['profile' => 'Jetson AGX Orin (64 GB)', 'precision' => 'INT8', 'latency' => '3.4 ms / frame', 'streams' => '4–8 cameras @ 30 FPS', 'fit' => 'High-speed conveyor line'],
            ['profile' => 'NVIDIA L4 PCIe (24 GB)', 'precision' => 'INT8', 'latency' => '2.1 ms / frame', 'streams' => '12–16 cameras @ 30 FPS', 'fit' => 'Multi-line plant rack'],
            ['profile' => 'Multi-GPU Triton Cluster', 'precision' => 'FP16 / INT8', 'latency' => '1.8 ms / batch', 'streams' => '32+ cameras via gRPC', 'fit' => 'Multi-facility central hub'],
        ],
        'snippets' => [
            [
                'id' => 'deepstream',
                'label' => 'DeepStream Config',
                'filename' => 'ter_x1_deepstream_app.txt',
                'code' => <<<'CODE'
[application]
enable-perf-measurement=1
perf-measurement-interval-sec=5

[source0]
enable=1
type=4
uri=rtsp://station-st04.local:554/optical_top
gpu-id=0
num-sources=1

[streammux]
gpu-id=0
batch-size=1
width=1280
height=720
batched-push-timeout=40000

[primary-gie]
enable=1
gpu-id=0
model-engine-file=ter_x1_yolov8_fp16.engine
config-file=ter_x1_pgie_config.txt
interval=0

[sink0]
enable=1
type=6
msg-conv-payload-type=0
msg-broker-proto-lib=/opt/nvidia/deepstream/deepstream/lib/libnvds_kafka_proto.so
CODE,
            ],
            [
                'id' => 'tao',
                'label' => 'TAO Fine-Tune CLI',
                'filename' => 'train_ter_x1.sh',
                'code' => <<<'CODE'
# Train Ter X.1 defect detector using free NVIDIA TAO Toolkit
tao model yolo_v4 train \
  -e /specs/ter_x1_defect_spec.txt \
  -r /results/ter_x1_v1 \
  -k tervanos_tao_key

# Prune redundant channels for Jetson edge deployment
tao model yolo_v4 prune \
  -m /results/ter_x1_v1/weights/yolov4_epoch_080.hdf5 \
  -e /specs/ter_x1_defect_spec.txt \
  -o /results/ter_x1_pruned/model_pruned.hdf5 \
  -eq union -pth 0.5 -k tervanos_tao_key

# Export ONNX artifact for TensorRT engine compilation
tao model yolo_v4 export \
  -m /results/ter_x1_pruned/model_pruned.hdf5 \
  -o /artifacts/ter_x1_defect.onnx \
  --data_type int8 --cal_image_dir /datasets/calibration/
CODE,
            ],
            [
                'id' => 'tensorrt',
                'label' => 'TensorRT Engine',
                'filename' => 'build_trt_engine.sh',
                'code' => <<<'CODE'
# Build hardware-tuned TensorRT FP16 engine from exported ONNX
trtexec \
  --onnx=/artifacts/ter_x1_defect.onnx \
  --saveEngine=/engines/ter_x1_yolov8_fp16.engine \
  --fp16 \
  --minShapes=images:1x3x640x640 \
  --optShapes=images:4x3x640x640 \
  --maxShapes=images:8x3x640x640 \
  --memPoolSize=workspace:2048MiB \
  --warmUp=500 --iterations=200

# Target outputs:
#   Jetson Orin Nano (FP16): ~7.8 ms mean latency
#   NVIDIA L4 PCIe (INT8):   ~2.1 ms mean latency
CODE,
            ],
            [
                'id' => 'triton',
                'label' => 'Triton Python Client',
                'filename' => 'ter_x1_triton_client.py',
                'code' => <<<'CODE'
import numpy as np
import tritonclient.grpc as grpcclient

client = grpcclient.InferenceServerClient(url="triton.tervanos.local:8001")

# GPU pre-processed NCHW tensor from CV-CUDA
frame_tensor = np.zeros((1, 3, 640, 640), dtype=np.float32)

inputs = [grpcclient.InferInput("images", frame_tensor.shape, "FP32")]
inputs[0].set_data_from_numpy(frame_tensor)
outputs = [grpcclient.InferRequestedOutput("detections")]

result = client.infer(model_name="ter_x1_defect_v1", inputs=inputs, outputs=outputs)
boxes = result.as_numpy("detections")

print({"product": "Ter X.1", "detections_count": len(boxes), "disposition": "PASS" if len(boxes) == 0 else "REVIEW"})
CODE,
            ],
        ],
    ],
];

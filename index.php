<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Resep Aesthetic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f0f4f4; /* Soft Grey-Teal */
            color: #2d3436;
        }
        .navbar-brand {
            font-weight: 700;
            color: #00b894 !important;
        }
        .recipe-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease-in-out;
            background: #ffffff;
            overflow: hidden;
        }
        .recipe-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .recipe-img {
            height: 220px;
            object-fit: cover;
        }
        .badge-cuisine {
            background-color: #00b894; /* Teal */
            font-weight: 500;
        }
        .btn-detail {
            background-color: #ff7675; /* Soft Coral/Orange */
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-detail:hover {
            background-color: #d63031;
            color: white;
        }
        .prep-time {
            font-size: 0.85rem;
            color: #636e72;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-5">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🍽️ ResepKita</span>
    </div>
</nav>

<div class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Eksplorasi Rasa Dunia</h2>
        <p class="text-muted">Temukan resep terbaik untuk hidangan keluarga Anda</p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        <?php
        $url = "https://dummyjson.com/recipes";
        
        // Menggunakan context untuk bypass SSL jika masih error
        $context = stream_context_create(["ssl" => ["verify_peer" => false, "verify_peer_name" => false]]);
        $response = file_get_contents($url, false, $context);
        
        if ($response) {
            $data = json_decode($response, true);
            foreach ($data['recipes'] as $recipe) {
                ?>
                <div class="col">
                    <div class="card recipe-card h-100 shadow-sm">
                        <img src="<?= $recipe['image']; ?>" class="card-img-top recipe-img" alt="<?= $recipe['name']; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-cuisine rounded-pill"><?= $recipe['cuisine']; ?></span>
                                <span class="text-warning fw-bold">★ <?= $recipe['rating']; ?></span>
                            </div>
                            <h5 class="card-title fw-bold mb-3"><?= $recipe['name']; ?></h5>
                            <div class="prep-time d-flex justify-content-between mt-auto">
                                <span>⏱️ <?= $recipe['prepTimeMinutes'] + $recipe['cookTimeMinutes']; ?> Mins</span>
                                <span>🔥 <?= $recipe['difficulty']; ?></span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4">
                            <button type="button" class="btn btn-detail w-100 py-2" data-bs-toggle="modal" data-bs-target="#modal<?= $recipe['id']; ?>">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modal<?= $recipe['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 20px;">
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold"><?= $recipe['name']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img src="<?= $recipe['image']; ?>" class="img-fluid rounded mb-3" alt="">
                                <h6><strong>Bahan-bahan:</strong></h6>
                                <ul class="text-muted">
                                    <?php foreach ($recipe['ingredients'] as $ing): ?>
                                        <li><?= $ing; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <h6 class="mt-3"><strong>Cara Memasak:</strong></h6>
                                <ol class="text-muted">
                                    <?php foreach ($recipe['instructions'] as $step): ?>
                                        <li><?= $step; ?></li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk Online</title>
    <!-- CSS Bootstrap 5 melalui CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Mengatur agar gambar produk proporsional dan berada di tengah kontainer */
        .card-img-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background-color: #fff;
        }
        .card-img-container img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        /* Efek hover opsional untuk mempercantik kartu */
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
        }
    </style>
</head>
<body class="bg-light">

<div class="container my-5">
    <h2 class="text-center mb-5 fw-bold text-dark">Katalog Produk Online</h2>
    
    <!-- Grid System Bootstrap -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        
        <?php 
        $url = "https://fakestoreapi.com/products"; 
        $response = file_get_contents($url); 
        $products = json_decode($response); 
        
        foreach($products as $product) 
        { 
        ?> 
            <!-- Kolom Grid -->
            <div class="col">
                <!-- Card Bootstrap -->
                <div class="card h-100 product-card border-0 shadow-sm rounded-3">
                    
                    <!-- Kontainer Gambar -->
                    <div class="card-img-container border-bottom">
                        <img src="<?= $product->image ?>" alt="<?= htmlspecialchars($product->title) ?>">
                    </div>
                    
                    <!-- Body Card -->
                    <div class="card-body d-flex flex-column">
                        <!-- Kategori Produk (Kecil & Berwarna Abu-abu) -->
                        <span class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.75rem;">
                            <?= htmlspecialchars($product->category) ?>
                        </span>
                        
                        <!-- Judul Produk (Dibatasi maksimal 2 baris agar rapi) -->
                        <h5 class="card-title fw-bold text-dark mb-2" style="font-size: 0.95rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.7rem;">
                            <?= htmlspecialchars($product->title) ?>
                        </h5>
                        
                        <!-- Deskripsi Produk Singkat -->
                        <p class="card-text text-secondary mb-3" style="font-size: 0.85rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; height: 3.6rem;">
                            <?= htmlspecialchars($product->description) ?>
                        </p>
                        
                        <!-- Harga dan Rating (Otomatis terdorong ke paling bawah) -->
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold text-primary">$<?= number_format($product->price, 2) ?></span>
                            <small class="text-warning fw-semibold">
                                ⭐ <?= $product->rating->rate ?> <span class="text-muted">(<?= $product->rating->count ?>)</span>
                            </small>
                        </div>
                    </div>
                    
                    <!-- Footer Card untuk Tombol Aksi -->
                    <div class="card-footer bg-transparent border-0 p-3 pt-0">
                        <button class="btn btn-primary w-100 rounded-2 fw-medium btn-sm">Beli Sekarang</button>
                    </div>
                    
                </div>
            </div>
        <?php 
        } 
        ?>

    </div>
</div>

<!-- JS Bootstrap 5 melalui CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
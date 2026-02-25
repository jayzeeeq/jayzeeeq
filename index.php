<?php
include("db.php"); // Siguraduhing tama ang connection variable na $conn
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watsons Online | Products</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <style>
        /* --- GLOBAL THEME --- */
        :root {
            --primary-teal: #00a5a8;
            --dark-accent: #2c3e50;
            --soft-bg: #fdfdfd;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* --- HEADER --- */
        header {
            background-color: white;
            border-bottom: 3px solid var(--primary-teal);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        header .logo img {
            width: 140px;
        }

        nav a {
            color: var(--dark-accent);
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            color: var(--primary-teal);
        }

        /* --- PRODUCT CARDS --- */
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.15);
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: contain;
            padding: 15px;
            background: #fff;
        }

        .card-body span {
            display: block;
            text-align: center;
        }

        .product-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .product-price {
            color: var(--primary-teal);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .btn-buy {
            background-color: var(--dark-accent);
            color: white;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            border: none;
            transition: 0.3s;
        }

        .btn-buy:hover {
            background-color: var(--primary-teal);
            color: white;
        }

        /* --- MODAL STYLING --- */
        .modal-content {
            border-radius: 25px;
            border: none;
            overflow: hidden;
        }

        .custom-modal-header {
            background-color: var(--primary-teal);
            color: white;
            padding: 20px;
            border: none;
        }

        .modal-product-img {
            border-radius: 15px;
            background: white;
            padding: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            max-height: 200px;
            object-fit: contain;
        }

        .input-group-text {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .total-box {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer {
            padding: 30px;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">
        <img src="pics/watsons7170-removebg-preview.png" alt="Logo">
    </div>
    <nav>
     
    <h1>Puta</h1>
      
    </nav>
</header>

<div class="container mt-5">
    <div class="row g-4">

    <?php
    $sql = "SELECT * FROM products";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <img src="images/<?= $row['product_image'] ?>" alt="<?= $row['product_name'] ?>" class="card-img-top">
                
                <div class="card-body">
                    <span class="product-name"><?= $row['product_name'] ?></span>
                    <span class="product-price">₱<?= number_format($row['price'], 2) ?></span>
                </div>

                <div class="p-3">
                    <button class="btn btn-buy w-100" data-bs-toggle="modal" data-bs-target="#product-<?= $row['product_id'] ?>">
                        Buy Now
                    </button>
                </div>
            </div>

            <div class="modal fade" id="product-<?= $row['product_id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header custom-modal-header">
                            <h5 class="modal-title fw-bold">Order Details</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <img src="images/<?= $row['product_image'] ?>" class="modal-product-img mb-3 w-100">
                                <h4 class="fw-bold mb-1"><?= $row['product_name'] ?></h4>
                                <p class="text-muted">₱<?= number_format($row['price'], 2) ?> per unit</p>
                            </div>

                            <form action="insert.php" method="post">
                                <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                <input type="hidden" id="base-price-<?= $row['product_id'] ?>" value="<?= $row['price'] ?>">

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="small fw-bold text-uppercase mb-1">Quantity</label>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(<?= $row['product_id'] ?>, -1)">-</button>
                                            <input type="number" class="form-control text-center fw-bold" id="qty-<?= $row['product_id'] ?>" name="qty" value="1" min="1" onchange="updateTotal(<?= $row['product_id'] ?>)">
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(<?= $row['product_id'] ?>, 1)">+</button>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text">User</span>
                                            <input type="text" class="form-control" name="user" placeholder="Full Name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text">📞</span>
                                            <input type="text" class="form-control" name="contact" placeholder="Phone" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="total-box">
                                            <span class="fw-bold text-secondary">GRAND TOTAL:</span>
                                            <span class="fs-4 fw-bold text-dark">₱<span id="display-total-<?= $row['product_id'] ?>"><?= number_format($row['price'], 2) ?></span></span>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-buy w-100 mt-4 py-2 fs-5" onclick="alert('Thank you! Processing your order...')">
                                    Confirm Order
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>

    <?php } ?>

    </div>
</div>

<div class="footer mt-5 text-center">
    <p>Copyright © 2024 Watsons Online Store. All Rights Reserved.</p>
</div>

<script>
// Function para sa plus at minus buttons
function changeQty(id, delta) {
    const qtyInput = document.getElementById(`qty-${id}`);
    let currentVal = parseInt(qtyInput.value);
    let newVal = currentVal + delta;
    
    if (newVal < 1) newVal = 1;
    qtyInput.value = newVal;
    
    updateTotal(id);
}

// Function para i-calculate ang total price
function updateTotal(id) {
    const price = parseFloat(document.getElementById(`base-price-${id}`).value);
    const qty = parseInt(document.getElementById(`qty-${id}`).value);
    const total = (price * qty).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
    // I-update yung label na nakikita ng user
    document.getElementById(`display-total-${id}`).innerText = total;
}
</script>

</body>
</html>
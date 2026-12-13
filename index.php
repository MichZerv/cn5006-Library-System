<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>

    <!-- Bootstrap CSS (εξωτερική βιβλιοθήκη από CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Τα δικά μας στυλ (μικρές προσαρμογές πάνω στο Bootstrap) -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ===== 1. Κεφαλίδα / μενού ===== -->
    <nav class="navbar navbar-expand-md navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">📚 Δημοτική Βιβλιοθήκη</a>

            <!-- Κουμπί hamburger: εμφανίζεται μόνο σε μικρές οθόνες -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">
                <div class="ms-auto d-flex gap-2 py-2 py-md-0">
                    <a href="login.php" class="btn btn-outline-light">Σύνδεση</a>
                    <a href="register.php" class="btn btn-warning">Εγγραφή</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- ===== 2. Καλωσόρισμα ===== -->
        <section class="hero text-center text-white py-5">
            <div class="container">
                <h1 class="display-5 fw-bold">Καλωσορίσατε!</h1>
                <p class="lead">ΤΟ ΚΕΙΜΕΝΟ ΣΟΥ (καλωσόρισμα)</p>
                <a href="register.php" class="btn btn-warning btn-lg">Γίνε μέλος</a>
            </div>
        </section>

        <!-- ===== 3. Ποιοι είμαστε ===== -->
        <section class="container py-5">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h2>Ποιοι είμαστε</h2>
                    <p>ΤΟ ΚΕΙΜΕΝΟ ΣΟΥ (για τη βιβλιοθήκη)</p>
                </div>
                <div class="col-md-6">
                    <img src="pictures/library.jpg" class="img-fluid rounded shadow"
                         alt="Το εσωτερικό της βιβλιοθήκης">
                </div>
            </div>
        </section>

        <!-- ===== 4. Ωράριο και επικοινωνία ===== -->
        <section class="bg-light py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">🕘 Ωράριο</h3>
                                <p class="card-text">ΤΟ ΩΡΑΡΙΟ ΣΟΥ</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title">📞 Επικοινωνία</h3>
                                <p class="card-text">Διεύθυνση, τηλέφωνο, email</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== 5. Χάρτης ===== -->
        <section class="container py-5">
            <h2 class="mb-3">Πού θα μας βρείτε</h2>
            <!-- Εδώ θα φορτώσει ο χάρτης Leaflet (επόμενο βήμα) -->
            <div id="map"></div>
        </section>
    </main>

    <!-- ===== 6. Υποσέλιδο ===== -->
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

    <!-- Bootstrap JS (για να δουλεύει το hamburger μενού) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
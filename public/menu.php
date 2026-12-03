<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bean There</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Navbar adapted from the Bootstrap docs: getbootstrap.com/docs/5.3/components/navbar/ -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="menu.php">Bean There</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="signin.php">Sign-in</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
    <div class="container my-4">
        <h1>Today's Menu</h1>
        <p>Fresh coffee and tea, made to order!! (ignore the last</p>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Flat White</h5>
                        <p class="card-text">Double shot, silky milk.</p>
                        <p class="fw-bold">&pound;3.20</p>
                        <a href="drink.php" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Mocha</h5>
                        <p class="card-text">Espresso with chocolate.</p>
                        <p class="fw-bold">&pound;3.80</p>
                        <a href="drink.php" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Chai Latte</h5>
                        <p class="card-text">Spiced tea with steamed milk.</p>
                        <p class="fw-bold">&pound;3.50</p>
                        <a href="drink.php" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">???</h5>
                        <p class="card-text">Please do not drink this.</p>
                        <p class="fw-bold">&pound;99.99</p>
                        <a href="drink.php" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
        </div> 
    </div>

    <button class="btn btn-primary">Test</button>
</body>
</html>
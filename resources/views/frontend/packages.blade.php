<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Modern Package Cards</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    :root {
      --primary: #007bff;
      --success: #28a745;
      --icon-gradient: linear-gradient(45deg, #28a745, #20c997);
      --advanced-icon-gradient: linear-gradient(45deg, #007bff, #6610f2);
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(to right, #eef2f3, #8e9eab);
      padding: 40px 20px;
    }

    h2 {
      font-weight: 700;
      font-size: 2rem;
      color: #333;
    }

    .tab-content {
      margin-top: 30px;
    }

    .card-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .package-card {
      position: relative;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,0.3);
      border-radius: 20px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      width: 100%;
      max-width: 300px;
      overflow: hidden;
    }

    .package-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .package-card::after {
      content: "";
      position: absolute;
      top: 0;
      left: -75%;
      width: 50%;
      height: 100%;
      background: linear-gradient(120deg, rgba(255,255,255,0.3), rgba(255,255,255,0.1));
      transform: skewX(-25deg);
    }

    .package-card:hover::after {
      animation: shine 1s ease forwards;
    }

    @keyframes shine {
      100% {
        left: 125%;
      }
    }

    .package-header {
      border-radius: 20px 20px 0 0;
      padding: 25px 20px 20px;
      background: var(--primary);
      color: white;
      text-align: center;
      font-size: clamp(1.2rem, 2vw, 1.6rem);
      font-weight: 600;
    }

    .package-header.advanced {
      background: var(--success);
    }

    .package-body {
      padding: 25px;
      text-align: center;
    }

    .price-tag {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 15px;
      color: var(--primary);
    }

    .price-tag.advanced {
      color: var(--success);
    }

    .features {
      list-style: none;
      padding: 0;
      margin-bottom: 20px;
      text-align: left;
    }

    .features li {
      margin-bottom: 10px;
      color: #444;
      display: flex;
      align-items: center;
      font-size: 15px;
      cursor: pointer;
    }

    .features li i {
      background: var(--icon-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 18px;
      margin-right: 10px;
      transition: transform 0.2s;
    }

    .features li:hover i {
      animation: pulse 0.6s ease-in-out;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.15); }
      100% { transform: scale(1); }
    }

    .btn-custom {
      width: 100%;
      padding: 10px;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      transform: scale(1.05);
    }

    .badge-offer {
      position: absolute;
      top: 15px;
      right: -10px;
      background: #ff4757;
      color: white;
      padding: 5px 12px;
      font-size: 12px;
      font-weight: bold;
      border-radius: 0 0 8px 8px;
      transform: rotate(10deg);
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      z-index: 2;
    }

    @media (max-width: 768px) {
      .package-card {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <!-- Heading and Back Button Row -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Packages</h2>
      <a href="javascript:history.back()" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left-circle"></i> Back
      </a>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">Basic</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced" type="button" role="tab">Advanced</button>
      </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
      <!-- Basic Tab -->
      <div class="tab-pane fade show active" id="basic" role="tabpanel">
        <div class="card-wrapper mt-4">
          <!-- 1 Month -->
          <div class="card package-card">
            <div class="badge-offer">Save 10%</div>
            <div class="package-header">1 Month</div>
            <div class="package-body">
              <div class="price-tag">₹ 666</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
              </ul>
              <a href="#" class="btn btn-primary btn-custom">Choose Plan</a>
            </div>
          </div>

          <!-- 2 Months -->
          <div class="card package-card">
            <div class="badge-offer">Offer</div>
            <div class="package-header">2 Months</div>
            <div class="package-body">
              <div class="price-tag">₹ 444</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
              </ul>
              <a href="#" class="btn btn-primary btn-custom">Choose Plan</a>
            </div>
          </div>

          <!-- 3 Months (Best Value) -->
          <div class="card package-card">
            <div class="badge-offer">Best Value</div>
            <div class="package-header">3 Months</div>
            <div class="package-body">
              <div class="price-tag">₹ 1999</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
              </ul>
              <a href="#" class="btn btn-primary btn-custom">Choose Plan</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Advanced Tab -->
      <div class="tab-pane fade" id="advanced" role="tabpanel">
        <div class="card-wrapper mt-4">
          <!-- 1 Month -->
          <div class="card package-card advanced">
            <div class="badge-offer">Save 5%</div>
            <div class="package-header advanced">1 Month</div>
            <div class="package-body">
              <div class="price-tag advanced">₹ 833</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
                <li><i class="bi bi-check-circle-fill"></i>Show Auto Profile Match</li>
              </ul>
              <a href="#" class="btn btn-success btn-custom">Choose Plan</a>
            </div>
          </div>

          <!-- 2 Months -->
          <div class="card package-card advanced">
            <div class="badge-offer">Save 20%</div>
            <div class="package-header advanced">2 Months</div>
            <div class="package-body">
              <div class="price-tag advanced">₹ 1666</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
                <li><i class="bi bi-check-circle-fill"></i>Show Auto Profile Match</li>
              </ul>
              <a href="#" class="btn btn-success btn-custom">Choose Plan</a>
            </div>
          </div>

          <!-- 3 Months -->
          <div class="card package-card advanced">
            <div class="badge-offer">Limited Time</div>
            <div class="package-header advanced">3 Months</div>
            <div class="package-body">
              <div class="price-tag advanced">₹ 2499</div>
              <ul class="features">
                <li><i class="bi bi-check-circle-fill"></i>25 Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>5 Daily Contact View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Express Interest</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Horoscope View</li>
                <li><i class="bi bi-check-circle-fill"></i>25 Gallery Image View</li>
                <li><i class="bi bi-check-circle-fill"></i>90 Validity Days</li>
                <li><i class="bi bi-check-circle-fill"></i>Show Auto Profile Match</li>
              </ul>
              <a href="#" class="btn btn-success btn-custom">Choose Plan</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

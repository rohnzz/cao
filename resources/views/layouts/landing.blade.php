<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Creative Campus Collective | DSSC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #4361ee;
      --secondary: #3a0ca3;
      --accent: #f72585;
      --light: #f8f9fa;
      --dark: #212529;
    }
    
    body {
      background: linear-gradient(135deg, #f8f9fa, #e2e6ea);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .artistic-header {
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      color: white;
      position: relative;
      overflow: hidden;
    }
    
    .artistic-header::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path fill="rgba(255,255,255,0.1)" d="M0,0 L100,0 L100,100 Q50,80 0,100 Z"/></svg>');
      background-size: 100% auto;
      background-position: bottom;
      background-repeat: no-repeat;
    }
    
    .club-card {
      transition: all 0.3s ease;
      border: none;
      background-color: white;
      border-radius: 12px !important;
      overflow: hidden;
      position: relative;
    }
    
    .club-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--accent), var(--primary));
    }
    
    .club-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(67, 97, 238, 0.2) !important;
    }
    
    .club-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    
    .btn-artistic {
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      border: none;
      padding: 12px 35px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      border-radius: 50px;
      box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
      transition: all 0.3s ease;
    }
    
    .btn-artistic:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
    }
    
    .logo-container {
      background: white;
      width: 120px;
      height: 120px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      border: 3px solid var(--primary);
    }
    
    .logo-container img {
      max-width: 80px;
    }
    
    .footer-artistic {
      background: linear-gradient(45deg, var(--dark), #343a40);
      color: white;
      position: relative;
    }
    
    .footer-artistic::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--accent), var(--primary));
    }
  </style>
</head>
<body>

  <header class="text-center py-5 artistic-header shadow-sm">
    <div class="container position-relative z-index-1">
      <div class="logo-container mb-4">
        <img src="{{ asset('img/cao_logo.jpg') }}" alt="Creative Collective Logo">
      </div>
      <h1 class="fw-bold display-4 mb-3">Creative Campus Collective</h1>
      <p class="lead mb-0">Where Art, Innovation, and Community Collide</p>
    </div>
  </header>

  <main class="container py-5">
    <div class="text-center mb-5">
      <h2 class="mb-3" style="color: var(--secondary);">Discover Your Creative Potential</h2>
      <p class="text-muted fs-5">Join our vibrant community of students and teachers exploring artistic expression.</p>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="p-4 shadow-sm club-card text-center h-100">
          <div class="club-icon">🎨</div>
          <h4 class="fw-bold mb-3">Visual Arts Guild</h4>
          <p>Explore painting, digital art, and sculpture with fellow creatives.</p>
          <div class="mt-3 text-primary small fw-bold">Weekly Workshops</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 shadow-sm club-card text-center h-100">
          <div class="club-icon">🎭</div>
          <h4 class="fw-bold mb-3">Performing Arts</h4>
          <p>From theater to dance - express yourself on stage.</p>
          <div class="mt-3 text-primary small fw-bold">Open Auditions</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 shadow-sm club-card text-center h-100">
          <div class="club-icon">📸</div>
          <h4 class="fw-bold mb-3">Media Collective</h4>
          <p>Photography, filmmaking, and digital storytelling.</p>
          <div class="mt-3 text-primary small fw-bold">Equipment Provided</div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-6">
        <div class="p-4 shadow-sm club-card text-center h-100">
          <div class="club-icon">✍️</div>
          <h4 class="fw-bold mb-3">Literary Circle</h4>
          <p>Creative writing, poetry slams, and publishing opportunities.</p>
          <div class="mt-3 text-primary small fw-bold">Annual Anthology</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="p-4 shadow-sm club-card text-center h-100">
          <div class="club-icon">🎼</div>
          <h4 class="fw-bold mb-3">Music Innovation</h4>
          <p>From classical to electronic - create and collaborate.</p>
          <div class="mt-3 text-primary small fw-bold">Recording Studio Access</div>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <h3 class="mb-4" style="color: var(--secondary);">Ready to Create With Us?</h3>
      <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('login') }}" class="btn btn-artistic text-white">Join Now</a>
        <!-- <a href="#" class="btn btn-primary px-4">Join Now</a> -->
        <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">Faculty Portal</a>
      </div>
    </div>
  </main>

  <footer class="text-center py-4 footer-artistic">
    <div class="container">
      <p class="mb-1">&copy; {{ now()->year }} Creative Campus Collective | DSSC</p>
      <p class="mb-0">Contact: <a href="mailto:creative@dssc.edu" class="text-white">creative@dssc.edu</a></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background-color: #004F39; border-color: #004F39;">
  <div class="container">
    <a class="navbar-brand text-purple" href="index.php"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(20%) sepia(90%) saturate(700%) hue-rotate(270deg);"></span>
    </button>
    
<style>
.nav {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 10px; /* Tinggi navbar diperkecil */
  background: white;
  z-index: 1000;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}
   
.main-nav {
    width: 100%;
}
nav ul {
  padding-right: 20px; 
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 10px;
}

.nav-links {
    display: flex;
    gap: 2rem; /* Jarak antar menu */
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-links a {
    margin-left: 40px;
    color: white;
    text-decoration: none;
    font-size: 1.1rem;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    padding: 0.5rem 1rem;
    transition: all 0.3s;
}

.nav-links a:hover {
    background-color: #555;
    border-radius: 5px;
}

.logo {
    color: white;
    margin-left: 25px;
    font-size: 1.5rem;
    font-family: "Italiana";
    src: url("Italiana-Regular.ttf") format("truetype");
    font-weight: normal;
    font-style: normal;
}

</style>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <nav class="main-nav">
    <div class="nav-container">
        <h1 class="logo">sepintas</h1>
        
    <ul class="nav-links">
        <li><a href="index.php?halaman=home">Home</a></li>
        <li><a href="index.php?halaman=menu">Menu</a></li>
        <li><a href="sign_in.php">Checkout</a></li>
        <li><a href="index.php?halaman=kontak">Contact</a></li>
        <li><a href="index.php?halaman=about_us">About us</a></li>
    </ul>
    <!-- Profile Icon Start -->
     <!-- <a href="../halaman/profile.php" class="d-flex align-items-center ms-3" style="color: white; font-size: 1.5rem;">
        <i class="bi bi-person-circle"></i>
    </a> -->

    </div>
</nav>
    </div>
  </div>
</nav>

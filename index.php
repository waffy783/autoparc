<!DOCTYPE html>
<html>
<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>CENEEMA AUTO PARC</title>

		<!-- Site favicon -->
		<link
			rel="apple-touch-icon"
			sizes="180x180"
			href="vendors/images/caro parc auto.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="32x32"
			href="vendors/images/caro parc auto.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="24x16"
			href="vendors/images/caro parc auto.png"
		/>



    <link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
        <style>
    * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
          }
          body {
  display: flex;
  align-items: center;
  justify-content: right;
  min-height: 100vh;
  background-image: url('vendors/images/tract.jpg');
  background-repeat: no-repeat;
  background-position: center;
  background-size: cover;

}
@media (max-width: 767px) { /* Pour les téléphones */
  body {
    margin-left: 150px;
  }
}

@media (min-width: 768px) and (max-width: 1024px) { /* Pour les tablettes */
  body {
    margin-right: 250px; /* Ajustez cette valeur selon vos besoins */
  }
}

@media (min-width: 1025px) { /* Pour les ordinateurs */
  body {
    margin-right: 150px;
  }
}

section {
    position: relative;
    max-width: 400px;
    background-color: transparent;
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 20px;
    backdrop-filter: blur(55px);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem 3rem;
}

h1 {
    font-size: 2rem;
    color: #fff;
    text-align: center;
}

/* Pour les téléphones */
@media (max-width: 767px) {
    section {
        max-width: 100%; /* Utiliser toute la largeur disponible */
        padding: 2rem 1rem; /* Ajouter plus de padding */
    }

    h1 {
        font-size: 2.5rem; /* Augmenter la taille de la police */
    }
}

/* Pour les tablettes */
@media (min-width: 768px) and (max-width: 1024px) {
    section {
        max-width: 100%; /* Utiliser toute la largeur disponible */
        padding: 2.5rem 2rem; /* Ajouter plus de padding */
    }

    h1 {
        font-size: 2.25rem; /* Augmenter la taille de la police */
    }
}

/* Pour les ordinateurs */
@media (min-width: 1025px) {
    section {
        max-width: 400px; /* Garder la largeur maximale pour les grands écrans */
        padding: 2rem 3rem; /* Garder le padding par défaut */
    }

    h1 {
        font-size: 2rem; /* Garder la taille de la police par défaut */
    }
}


span {
    font-size: 2rem;
    color: #fff;
    text-align: center;
}

.inputbox {
    position: relative;
    margin: 30px 0;
    max-width: 310px;
    border-bottom: 2px solid #fff;
}

.inputbox label {
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
    color: #fff;
    font-size: 1rem;
    pointer-events: none;
    transition: all 0.5s ease-in-out;
}

input:focus ~ label,
input:valid ~ label {
    top: -5px;
}

/* Pour les téléphones */
@media (max-width: 767px) {
    span {
        font-size: 2.5rem; /* Augmentez la taille de la police pour les petits écrans */
    }

    .inputbox {
        margin: 40px 0; /* Augmentez la marge pour les petits écrans */
        max-width: 350px; /* Augmentez la largeur maximale pour les petits écrans */
    }

    .inputbox label {
        font-size: 1.2rem; /* Augmentez la taille de la police du label pour les petits écrans */
    }
}

/* Pour les tablettes */
@media (min-width: 768px) and (max-width: 1024px) {
    span {
        font-size: 3.5rem; /* Augmentez la taille de la police pour les écrans moyens */
    }

    .inputbox {
        margin: 35px 0; /* Augmentez la marge pour les écrans moyens */
        max-width: 530px; /* Augmentez la largeur maximale pour les écrans moyens */
    }

    .inputbox label {
        font-size: 2.1rem; /* Augmentez la taille de la police du label pour les écrans moyens */
    }
}

/* Pour les ordinateurs */
@media (min-width: 1025px) {
    span {
        font-size: 1rem; /* Garder la taille de la police par défaut */
    }

    .inputbox {
        margin: 30px 0; /* Garder la marge par défaut */
        max-width: 310px; /* Garder la largeur maximale par défaut */
    }

    .inputbox label {
        font-size: 1rem; /* Garder la taille de la police par défaut */
    }
}


.inputbox input {
    width: 100%;
    height: 60px;
    background: transparent;
    border: none;
    outline: none;
    font-size: 1rem;
    padding: 0 35px 0 5px;
    color: #fff;
}

.inputbox ion-icon {
    position: absolute;
    right: 8px;
    color: #fff;
    font-size: 1.2rem;
    top: 20px;
}

.forget {
    margin: 35px 0;
    font-size: 0.85rem;
    color: #fff;
    display: flex;
    justify-content: space-between;
}

.forget label {
    display: flex;
    align-items: center;
}

.forget label input {
    margin-right: 3px;
}

/* Pour les téléphones */
@media (max-width: 767px) {
    .inputbox input {
        height: 70px; /* Augmentez la hauteur pour les petits écrans */
        font-size: 1.2rem; /* Augmentez la taille de la police pour les petits écrans */
        padding: 0 40px 0 10px; /* Augmentez le padding pour les petits écrans */
    }

    .inputbox ion-icon {
        font-size: 1.5rem; /* Augmentez la taille de l'icône pour les petits écrans */
        top: 25px; /* Ajustez la position pour les petits écrans */
    }

    .forget {
        margin: 40px 0; /* Augmentez la marge pour les petits écrans */
        font-size: 1rem; /* Augmentez la taille de la police pour les petits écrans */
    }

    .forget label input {
        margin-right: 5px; /* Augmentez la marge pour les petits écrans */
    }
}

/* Pour les tablettes */
@media (min-width: 768px) and (max-width: 1024px) {
    .inputbox input {
        height: 65px; /* Augmentez légèrement la hauteur pour les écrans moyens */
        font-size: 1.1rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
        padding: 0 37px 0 7px; /* Augmentez légèrement le padding pour les écrans moyens */
    }

    .inputbox ion-icon {
        font-size: 1.3rem; /* Augmentez légèrement la taille de l'icône pour les écrans moyens */
        top: 22px; /* Ajustez légèrement la position pour les écrans moyens */
    }

    .forget {
        margin: 37px 0; /* Augmentez légèrement la marge pour les écrans moyens */
        font-size: 0.95rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
    }

    .forget label input {
        margin-right: 4px; /* Augmentez légèrement la marge pour les écrans moyens */
    }
}

/* Pour les ordinateurs */
@media (min-width: 1025px) {
    .inputbox input {
        height: 60px; /* Garder la hauteur par défaut */
        font-size: 1rem; /* Garder la taille de la police par défaut */
        padding: 0 35px 0 5px; /* Garder le padding par défaut */
    }

    .inputbox ion-icon {
        font-size: 1.2rem; /* Garder la taille de l'icône par défaut */
        top: 20px; /* Garder la position par défaut */
    }

    .forget {
        margin: 35px 0; /* Garder la marge par défaut */
        font-size: 0.85rem; /* Garder la taille de la police par défaut */
    }

    .forget label input {
        margin-right: 3px; /* Garder la marge par défaut */
    }
}
.forget a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

.forget a:hover {
    text-decoration: underline;
}

button {
    width: 100%;
    height: 40px;
    border-radius: 40px;
    background-color: rgb(255, 255, 255, 1);
    border: none;
    outline: none;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.4s ease;
}

button:hover {
    background-color: rgb(255, 255, 255, 0.5);
}

.register {
    font-size: 0.9rem;
    color: #fff;
    text-align: center;
    margin: 25px 0 10px;
}

.register p a {
    text-decoration: none;
    color: #fff;
    font-weight: 600;
}

.register p a:hover {
    text-decoration: underline;
}

.container {
    display: flex;
    flex-direction: column; /* Aligne les éléments verticalement */
    align-items: center; /* Centre les éléments horizontalement */
}

.text-container {
    text-align: center;
    margin-top: 10px;
}

/* Pour les téléphones */
@media (max-width: 767px) {
    .forget a {
        font-size: 1.2rem; /* Augmentez la taille de la police pour les petits écrans */
    }

    button {
        height: 50px; /* Augmentez la hauteur pour les petits écrans */
        font-size: 1.2rem; /* Augmentez la taille de la police pour les petits écrans */
    }

    .register {
        font-size: 1.1rem; /* Augmentez la taille de la police pour les petits écrans */
        margin: 35px 0 15px; /* Augmentez la marge pour les petits écrans */
    }

    .register p a {
        font-size: 1.1rem; /* Augmentez la taille de la police pour les petits écrans */
    }

    .container {
        margin-top: 20px; /* Ajustez la marge pour les petits écrans */
    }

    .text-container {
        margin-top: 20px; /* Ajustez la marge pour les petits écrans */
    }
}

/* Pour les tablettes */
@media (min-width: 768px) and (max-width: 1024px) {
    .forget a {
        font-size: 1.1rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
    }

    button {
        height: 45px; /* Augmentez légèrement la hauteur pour les écrans moyens */
        font-size: 1.1rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
    }

    .register {
        font-size: 1rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
        margin: 30px 0 12px; /* Augmentez légèrement la marge pour les écrans moyens */
    }

    .register p a {
        font-size: 1rem; /* Augmentez légèrement la taille de la police pour les écrans moyens */
    }

    .container {
        margin-top: 15px; /* Ajustez légèrement la marge pour les écrans moyens */
    }

    .text-container {
        margin-top: 15px; /* Ajustez légèrement la marge pour les écrans moyens */
    }
}

/* Pour les ordinateurs */
@media (min-width: 1025px) {
    .forget a {
        font-size: 1rem; /* Garder la taille de la police par défaut */
    }

    button {
        height: 40px; /* Garder la hauteur par défaut */
        font-size: 1rem; /* Garder la taille de la police par défaut */
    }

    .register {
        font-size: 0.9rem; /* Garder la taille de la police par défaut */
        margin: 25px 0 10px; /* Garder la marge par défaut */
    }

    .register p a {
        font-size: 0.9rem; /* Garder la taille de la police par défaut */
    }

    .container {
        margin-top: 10px; /* Garder la marge par défaut */
    }

    .text-container {
        margin-top: 10px; /* Garder la marge par défaut */
    }
}

        </style>
    
    </head>
<body>
<section>
    <div class="login100-form validate-form" method="post" action="" id="loginForm">
  
    <div class="container">
    <img src="vendors/images/caro parc auto.png" width="150" height="100" alt="...">
    <div class="text-container">
        <span>CENEEMA AUTOPARC</span>
    </div>
</div>
            <div class="inputbox">
            <ion-icon name="lock-closed-outline"></ion-icon>
            <input class="input100" type="text" name="username"  id="inputLogin" required>
            <span class="focus-input100" data-placeholder="&#xf207;"></span>
            <label for="">Nom d'utilisateur</label> 
            </div>

            <div class="inputbox">
                <ion-icon name="lock-closed-outline"></ion-icon>
                <input class="input100" type="password" name="pass"  id="inputPassword" required>
                <span class="focus-input100" data-placeholder="&#xf191;"></span>
                <label for="">Mot de Passe</label>
            </div>
         
            <button type="submit" class="login100-form-btn" id="identifier">
            S'identifier
            </button>
            <div class="register">
                <p>Veuillez vous Rapproher de la Cellule Informatique en cas de mot de passe oublié!</a></p>
            </div>
</div>
    </section>
    <script src="js/jquery-3.6.0.min.js"></script>
	<script src="vendors/jquery/jquery.min.js"></script>
  	<script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
    <script>

$("#identifier").click(function() {
		  // Get the username and password from the form
		  const username = document.getElementById("inputLogin").value;
		  const password = document.getElementById("inputPassword").value;
	  
		  // Send the username and password to the server for validation
		  fetch("./db/login_query.php", {
			method: "POST",
			headers: {
			  "Content-Type": "application/json",
			},
			body: JSON.stringify({ username, password }),
		  })
		  .then((response) => response.json())
		  .then((data) => {
			if (data.success) {
	
    
	setTimeout(window.location.href = 'accueil.php', 10000);
			} else {
			  // If the login is unsuccessful, display an error message
			  alert("Incorrect username or password. Please try again.");
			}
		  })
		  .catch((error) => {
			console.error("Error:", error);
			alert("An error occurred. Please try again.");
		  });
		});


    	function alert(message) {
			swal({
				type: 'error',
				title: 'Oops...',
				text: message,
			})
		}
    	  </script>
</body>
</html>

<!DOCTYPE html>
<html>

<head>
<script src="https://cdn.socket.io/4.0.0/socket.io.min.js"></script> <!-- Inclure Socket.IO -->
	<style>
		.date-separator {
			text-align: center;
			margin: 10px 0;
			color: #777;
		}

		.date-separator span {
			background-color: #fff;
			padding: 5px 10px;
			border-radius: 5px;
			border: 1px solid #ccc;
		}
	</style>
	<?php include_once 'header.php'; ?>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Chat</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item">
										<a href="index.html">Accueil</a>
									</li>
									<li class="breadcrumb-item active" aria-current="page">
										Chat
									</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				<div class="bg-white border-radius-4 box-shadow mb-30">
					<div class="row no-gutters">
						<div class="col-lg-3 col-md-4 col-sm-12">
							<div class="chat-list bg-light-gray">
								<div class="chat-search">
									<span class="ti-search"></span>
									<input type="text" placeholder="Search Contact" />
								</div>
								<div
									class="notification-list chat-notification-list customscroll">
									<ul>
										<?php
										$result_membre = mysqli_query($bri_mysqli, "SELECT * FROM membre WHERE droit_membre <> 'USER' and id_membre<> '$userId'");
										$result_u = mysqli_query($bri_mysqli, "SELECT * FROM membre WHERE droit_membre = 'USER' and id_membre<> '$userId'");


										$id_chat = "";
										$photoProfil = "";
										$nomMembre = "";
										?>





										<?php

										while ($roww = mysqli_fetch_object($result_membre)) {
										?>
											<li class="ligne-cliqueable" data-id="<?php echo htmlspecialchars($roww->id_membre); ?>" onclick="setActive(this)">
												<a href="#">
													<img src="<?php echo htmlspecialchars($roww->photo); ?>" alt="" />
													<h3 class="clearfix"><?php echo htmlspecialchars($roww->nom_membre); ?></h3>
													<p>
														<i class="fa fa-circle text-light-green"></i> online
													</p>
												</a>
											</li>
										<?php
										}
										?>
										<div class="chat-search"></div>

										<?php
										while ($rowu = mysqli_fetch_object($result_u)) {
										?>
											<li class="ligne-cliqueable" data-id="<?php echo htmlspecialchars($rowu->id_membre); ?>" onclick="setActive(this)">
												<a href="#">
													<img src="<?php echo htmlspecialchars($rowu->photo); ?>" alt="" />
													<h3 class="clearfix"><?php echo htmlspecialchars($rowu->nom_membre); ?></h3>
													<p>
														<i class="fa fa-circle text-light-green"></i> online
													</p>
												</a>
											</li>
										<?php
										}
										?>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-lg-9 col-md-8 col-sm-12 section" id="masque_message">
							<div class="chat-detail ">
								<div class="chat-profile-header clearfix">
									<div class="left">
										<div class="clearfix ">
											<div class="chat-profile-photo">
												<img src="<?php echo htmlspecialchars($photoProfil); ?>" alt="" id="photoProfil" />
											</div>
											<div class="chat-profile-name">
												<h3 class="user-name" id="nomMembre"><?php echo htmlspecialchars($nomMembre); ?></h3>
											</div>
										</div>
									</div>
									<div class="right text-right">
										<div class="dropdown">
											<a
												class="btn btn-outline-primary dropdown-toggle"
												href="#"
												role="button"
												data-toggle="dropdown">
												Setting
											</a>
											<div class="dropdown-menu dropdown-menu-right">
												<a class="dropdown-item" href="#">Export Chat</a>
												<a class="dropdown-item text-light-orange" href="#">Delete Chat</a>
											</div>
										</div>
									</div>
								</div>
								<div class="chat-box">
									<div class="chat-desc customscroll">
										<ul>
											<div id="chatContainer">
												<!-- Les conversations seront affichées ici -->
											</div>

										</ul>
									</div>
									<div class="chat-footer">
										<div class="file-upload">
											<a href="#"><i class="fa fa-paperclip"></i></a>
										</div>
										<div class="chat_text_area">
											<textarea id="text_message" placeholder="Ecrivez votre message…"></textarea>
										</div>
										<div class="chat_send">
											<button class="btn btn-link" onclick="sendMessage()">
												<i class="icon-copy ion-paper-airplane"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php include_once 'footer.php'; ?>
			<!-- welcome modal start -->
			<script src="node_modules/socket.io/socket.io.js"></script>
			<!-- welcome modal end -->
			<!-- js -->
			<script src="vendors/scripts/core.js"></script>
			<script src="vendors/scripts/script.min.js"></script>
			<script src="vendors/scripts/process.js"></script>
			<script src="vendors/scripts/layout-settings.js"></script>

			<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

			<script>
				let id;

				function setActive(element) {
					const items = document.querySelectorAll('.ligne-cliqueable');
					items.forEach(function(item) {
						item.classList.remove('active');
					});
					element.classList.add('active');
					document.getElementById("masque_message").classList.remove("section");

					const photo = element.querySelector("img").getAttribute("src");
					const nom = element.querySelector("h3").textContent;

					document.getElementById("photoProfil").setAttribute("src", photo);
					document.getElementById("nomMembre").textContent = nom;

					// Récupérer l'ID utilisateur
					const id_user = element.getAttribute('data-id');
					console.log("ID de l'utilisateur sélectionné : " + id_user);
					$userId = <?php echo $userId; ?>;

					// Appeler une fonction pour mettre à jour les conversations (exemple)
					fetchConversations(id_user, $userId);
					recupID(id_user);
				}

				function fetchConversations(id_user, id_admin) {
					var data = {
						id_admin: id_admin,
						id_user: id_user
					};
					$.ajax({
						url: 'db/chat.php',
						method: 'POST',
						data: data,
						dataType: 'json',
						success: function(response) {
							console.log(response);

							let chatHtml = '';
							let lastDate = null; // Pour suivre la dernière date traitée

							for (let i = 0; i < response.length; i++) {
								const message = response[i];
								const messageDate = new Date(message.dates); // Convertir la date en objet Date
								const messageDateString = messageDate.toLocaleDateString(); // Formater la date (ex: mm/jj/aaaa)

								const today = new Date().toLocaleDateString(); // Date d'aujourd'hui formatée
								const yesterday = new Date();
								yesterday.setDate(yesterday.getDate() - 1); // Date d'hier
								const yesterdayString = yesterday.toLocaleDateString(); // Formatée

								const dayBeforeYesterday = new Date();
								dayBeforeYesterday.setDate(dayBeforeYesterday.getDate() - 2); // Date d'avant-hier
								const dayBeforeYesterdayString = dayBeforeYesterday.toLocaleDateString(); // Formatée

								// Afficher la date si elle est différente de la date précédente
								if (messageDateString !== lastDate) {
									let displayDate;
									if (messageDateString === today) {
										displayDate = "Aujourd'hui";
									} else if (messageDateString === yesterdayString) {
										displayDate = "Hier";
									} else if (messageDateString === dayBeforeYesterdayString) {
										displayDate = "Avant-Hier";
									} else {
										displayDate = messageDateString;
									}

									chatHtml += `
                        <li class="date-separator">
                            <span>${displayDate}</span>
                        </li>`;

									lastDate = messageDateString; // Mettre à jour la dernière date traitée
								}

								// Afficher le message
								if (message.sender_userid == id_admin) {
									chatHtml += `
                        <li class="clearfix admin_chat">
                            <span class="chat-img">
                                <img src="${message.photo}" alt="" />
                            </span>
                            <div class="chat-body clearfix">
                                <p>${message.messages}</p>
                                <div class="chat_time">${messageDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                            </div>
                        </li>`;
								}
								if (message.sender_userid == id_user) {
									chatHtml += `
                        <li class="clearfix">
                            <span class="chat-img">
                                <img src="${message.photo}" alt="" />
                            </span>
                            <div class="chat-body clearfix">
                                <p>${message.messages}</p>
                                <div class="chat_time">${messageDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                            </div>
                        </li>`;
								}
							}
							$('#chatContainer').html(chatHtml);

							// Faire défiler vers le bas après le chargement
							$('#chatContainer').scrollTop($('#chatContainer')[0].scrollHeight);

						},
						error: function(xhr, status, error) {
							console.error('Erreur lors de la récupération des conversations:', status, error, xhr);
						}
					});
				}

				function recupID(id_user) {
					id = id_user;

					return id;
				}

				function sendMessage() {
					id_user = <?php echo  $userId; ?>;
					var message = document.getElementById("text_message").value;

					var data = {
						id_ad: id_user,
						id_user2: id,
						message: message
					};
					$("#text_message").val('');
					$.ajax({
						url: 'db/chat.php',
						method: 'POST',
						data: data,
						dataType: 'json',
						success: function(response) {},
						error: function(xhr, status, error) {
							console.error('Erreur lors de la récupération des conversations:', status, error, xhr);
						}
					});
				}
			</script>
    <script>
        const socket = io('http://localhost:3004'); // Remplacez par l'URL de votre serveur si nécessaire

        function sendMessage() {
            const messageInput = document.getElementById('message');
            const message = messageInput.value;
            socket.emit('chat message', message); // Émet le message au serveur
            messageInput.value = ''; // Efface le champ de saisie
        }

        // Écoutez les messages du serveur
        socket.on('chat message', function(msg) {
            const item = document.createElement('li');
            item.textContent = msg;
            document.getElementById('messages').appendChild(item);
        });
    </script>
			</body>

</html>
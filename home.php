<?php
include 'includes/header.php';
?>

<div data-testid="app-provider" style="height: 100%">
    <div class="styled__StyledPageContainer-dashboard fullPage-container">
        <!-- SECUNDAIRE NAVBAR/ MENU/ TITLEBAR -->
        <div class="styled__HeaderDiv secundair-Navbar">
            <div class="styled__StyledHeader secundair-Navbar-container">
                <div class="styled__StyledHeaderTitle secundair-Navbar-container-title">
                    <div class="styled__TextDiv secundair-Navbar-title">
                        <h1 class="styled__StyledText Navbar-title">Mims IJswinkel BV</h1>
                    </div>
                    <div role="tablist" class="styled__StyledDiv NavTabs Navbar-tablist">
                        <div class="styled__StyledContainerDiv tabItems">
                            <button role="tab" tabindex="0" class="styled__StyledButton tabItems-btn btn-tab active">Ontdekken</button>
                        </div>
                        <div class="styled__StyledContainerDiv">
                            <button role="tab" tabindex="0" class="styled__StyledButton btn-tab">Dashboard</button>
                        </div>
                    </div>
                </div>

                <div class="styled__FlexEnd"></div>
            </div>
        </div>

        <!-- MAIN CONTENT PAGINA -->
        <div class="styled__StyledScrollDiv main-content-page">
            <div class="styled__BodyDiv">
                <div class="styled__StyledWrapper">
                    <!-- WELKOM, [USER] 👋 -->
                    <div class="styled__StyledWelcomeWrapper">
                        <div class="styled__StyledWelcomeColumn">
                            <div class="styled__StyledWelcomeTextWrapper">
                                <span class="Translate__TransText">
                                    <?php echo 'Welkom, ' . htmlspecialchars($_SESSION['employee']['first_name']) . ' ' . htmlspecialchars($_SESSION['employee']['last_name']) . ' 👋'; ?>
                                </span>
                                <!-- <img src="images/wavingHand.svg" class="styled__StyledImage"> -->
                            </div>
                            <p class="Translate__TransText">
                                Dit is een planning webApp om PDO te oefenen en te gebruiken voor in mijn portofolio!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
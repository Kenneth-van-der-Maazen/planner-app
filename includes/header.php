<?php
session_start();
require 'includes/user-class.php';

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <title>Index</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="images/favicon-2.ico">

    <link href="css/navbar.css" type="text/css" rel="stylesheet">
    <link href="css/page-content.css" type="text/css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div id="root" tabindex="-1">
        <div style="height: 100%">

            <header role="banner" class="styled__Header">
                <a class="navbar-brand BrandLink" href="home.php">
                    <img src="images/puzzle-outline-white.png" alt="Planner" width="48" height="48">
                </a>

                <nav class="navbar navbar-expand-lg styled__Navbar">
                    <ul class="styled__StyledList-ul">
                        <li class="styled__StyledItem-li">
                            <a title="Startpagina" id="menu-item-home" class="styled__StyledLink-a active" href="/home">
                                Startpagina
                                <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                </svg>
                            </a>
                            <div class="styled__StyledWrapper dropdown-menu-container">
                                <ul class="styled__StyledDropdown dropdown-container-items">
                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Startpagina" id="menu-item-your-schedule" class="styled__StyledLink dropdown-menu-list-a active" href="/page/your-schedule">
                                            Startpagina
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Uw rooster" id="menu-item-your-schedule" class="styled__StyledLink dropdown-menu-list-a" href="/page/your-schedule">
                                            Uw rooster
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Uw beschikbaarheid" id="menu-item-your-availability" class="styled__StyledLink dropdown-menu-list-a" href="/your-availability">
                                            Uw beschikbaarheid
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Loonstroken" id="menu-item-payslips" class="styled__StyledLink dropdown-menu-list-a" href="/page/payslips">
                                            Loonstroken
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Nieuws" id="menu-item-news" class="styled__StyledLink dropdown-menu-list-a" href="/page/news">
                                            Nieuws
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Evenementen" id="menu-item-events" class="styled__StyledLink dropdown-menu-list-a" href="/page/events">
                                            Evenementen
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="styled__StyledItem-li">
                            <a title="Rooster" id="menu-item-schedule" class="styled__StyledLink-a" href="/schedule">
                                Rooster
                                <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                </svg>
                            </a>
                            <div class="styled__StyledWrapper dropdown-menu-container">
                                <ul class="styled__StyledDropdown dropdown-container-items">
                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Rooster" id="menu-item-schedule-1" class="styled__StyledLink dropdown-menu-list-a" href="/page/schedule">
                                            Rooster
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Wijziging doorgeven" id="menu-item-pending-requests" class="styled__StyledLink dropdown-menu-list-a" href="/pending-requests">
                                            Wijziging doorgeven
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Verlof aanvraag" id="menu-item-absence-requests" class="styled__StyledLink dropdown-menu-list-a" href="/absence-requests">
                                            Verlof aanvragen
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Uw uren" id="menu-item-total-hours" class="styled__StyledLink dropdown-menu-list-a" href="/total-hours">
                                            Uw uren
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="styled__StyledItem-li">
                            <a title="Personen" id="menu-item-schedule" class="styled__StyledLink-a" href="/schedule">
                                Personen
                                <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                </svg>
                            </a>
                            <div class="styled__StyledWrapper dropdown-menu-container">
                                <ul class="styled__StyledDropdown dropdown-container-items">
                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Werknemers" id="menu-item-employees" class="styled__StyledLink dropdown-menu-list-a" href="/employees">
                                            Werknemers
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Werknemersgroepen" id="menu-item-employee-groups" class="styled__StyledLink dropdown-menu-list-a" href="/employee-groups">
                                            Werknemersgroepen
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Afdelingen" id="menu-item-departments" class="styled__StyledLink dropdown-menu-list-a" href="/departments">
                                            Afdelingen
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Contracten" id="menu-item-contracts" class="styled__StyledLink dropdown-menu-list-a" href="/page/contracts">
                                            Contracten
                                        </a>
                                    </li>

                                    <li class="styled__StyledItem dropdown-menu-list-items">
                                        <a title="Documenten" id="menu-item-documents" class="styled__StyledLink dropdown-menu-list-a" href="/page/documents">
                                            Documenten
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="styled__StyledItem-li">
                            <a title="Personen" id="menu-item-schedule" class="styled__StyledLink-a" href="/schedule">
                                Rapporten
                                <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                </svg>
                            </a>
                            <!-- DIV -->
                        </li>

                        <li class="styled__StyledItem-li">
                            <a title="Personen" id="menu-item-schedule" class="styled__StyledLink-a" href="/schedule">
                                Salarisadministratie
                                <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                </svg>
                            </a>
                            <!-- DIV -->
                        </li>

                        <li class="styled__StyledItem-li">
                            <a title="Instellingen" id="menu-item-settings" class="styled__StyledLink-a menu-list-a" href="/settings">Instellingen</a>
                        </li>

                    </ul>
                </nav>

                <div class="styled__RightSideContent">
                    <nav aria-label="Hulpnavigatie" class="styled__Nav">
                        <ul class="styled__StyledList-ul navbar-right">
                            <li class="styled__StyledItem-li">
                                <span title="Help" id="menu-item-help-root" role="button" tabindex="0" class="styled__StyledLink-a">
                                    Help
                                    <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK"><path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path></svg>
                                </span>
                                <div class="styled__StyledWrapper dropdown-menu-container navbar-right">
                                    <ul class="styled__StyledDropdown dropdown-container-items">
                                        <li class="styled__StyledItem dropdown-menu-list-items">
                                            <a title="Hulpcentrum" id="menu-item-help-center" href="#" target="_blank" rel="noopener noreferrer" class="styled__StyledLink dropdown-menu-list-a">Hulpcentrum</a>
                                        </li>

                                        <li class="styled__StyledItem dropdown-menu-list-items">
                                            <a title="Ontdekken" id="menu-item-release-notes" href="#" target="_blank" rel="noopener noreferrer" class="styled__StyledLink dropdown-menu-list-a">Ontdekken</a>
                                        </li>

                                        <li class="styled__StyledItem dropdown-menu-list-items">
                                            <a title="FAQ" id="menu-item-faq" href="#" target="_blank" rel="noopener noreferrer" class="styled__StyledLink dropdown-menu-list-a">FAQ</a>
                                        </li>

                                        <li class="styled__StyledItem dropdown-menu-list-items">
                                            <a title="Help chat" id="menu-item-show-hide-help-chat" href="#" target="_blank" rel="noopener noreferrer" class="styled__StyledLink dropdown-menu-list-a">Help-chat verbergen</a>
                                        </li>

                                        <li class="styled__StyledItem dropdown-menu-list-items">
                                            <a title="Status" id="menu-item-status" href="#" target="_blank" rel="noopener noreferrer" class="styled__StyledLink dropdown-menu-list-a">Status</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <!-- Berichten Inbox -->
                            <?php if (isset($_SESSION['login_status']) && $_SESSION['login_status'] === true): ?>
                                <li class="styled__StyledItem-li">
                                    <a title="Berichten" id="menu-item-messages" class="styled__StyledLink-a" href="/messages">
                                        <span class="MailIcon__IconContainer styled__StyledLink-a-span">
                                            <svg viewBox="0 0 16 16" aria-label="Berichten" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm MailIcon__StyledIcon-application__sc-x41285-1 hSkJEq">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.4 3H13.6C14.37 3 15 3.5625 15 4.25V11.75C15 12.4375 14.37 13 13.6 13H2.4C1.63 13 1 12.4375 1 11.75L1.007 4.25C1.007 3.5625 1.63 3 2.4 3ZM8 8.625L13.6 5.5V4.25L8 7.375L2.4 4.25V5.5L8 8.625Z"></path>
                                            </svg>
                                        </span>
                                        <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                        </svg>
                                    </a>

                                    <div class="styled__StyledWrapper dropdown-menu-container navbar-right">
                                        <ul class="styled__StyledDropdown dropdown-container-items">
                                            <header class="styled__Header-Navbar-right">
                                                <span class="Translate__TransText-messages gutueL">Berichten</span>
                                                <div>
                                                    <button title="Bericht versturen" class="styled__StyledButton styled__StyledIconButton btn-new-message">
                                                        <svg viewBox="0 0 16 16" class="styled__StyledSvg-sc-ar9jkl-0 dANMht">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5 1.7V3.1H10.1C9.7134 3.1 9.4 3.4134 9.4 3.8C9.4 4.1866 9.7134 4.5 10.1 4.5H11.5V5.9C11.5 6.2866 11.8134 6.6 12.2 6.6C12.5866 6.6 12.9 6.2866 12.9 5.9V4.5H14.3C14.6866 4.5 15 4.1866 15 3.8C15 3.4134 14.6866 3.1 14.3 3.1H12.9V1.7C12.9 1.3134 12.5866 1 12.2 1C11.8134 1 11.5 1.3134 11.5 1.7ZM14.44 13.32V7.68066C13.7811 8.06184 13.016 8.28 12.2 8.28C11.8243 8.28 11.4593 8.23374 11.1106 8.14661L7.72 10.52L2.12 6.6V5.48L7.72 9.4L10.0803 7.74779C8.83124 7.07572 7.93774 5.82817 7.75466 4.36H2.12C1.56 4.36 1 4.92 1 5.48V13.32C1 13.88 1.56 14.44 2.12 14.44H13.32C13.88 14.44 14.44 13.88 14.44 13.32Z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </header>

                                            <a class="styled__RowLink message-tab" href="/messages">
                                                <span class="styled__StyledText styled__BadgeText">0</span>
                                                <span class="Translate__TransText-messages gutueL">Postvak IN</span>
                                            </a>
                                        </ul>
                                    </div>
                                </li>
                            <?php endif; ?>
    

                            <!-- Login / User menu -->
                            <li class="styled__StyledItem-li">
                                <?php if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true): ?>
                                    <!-- Geen user ingelogd: toon inlogknop -->
                                    <a href="user/user-login.php" class="styled__StyledLink-a user-account-container">
                                        Inloggen
                                    </a>

                                <?php else: ?>
                                    <!-- User is ingelogd: toon dropdown menu -->
                                    <span title="Account" id="menu-item-profile-root" role="button" tabindex="0" class="styled__StyledLink-a user-account-container">
                                        <?php echo htmlspecialchars($_SESSION['employee']['first_name']); ?>
                                        <svg viewBox="0 0 16 16" role="presentation" class="styled__StyledSvg-sc-ar9jkl-0 egvlQm styled__Caret-application__sc-1sbabec-3 kSOxsK">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.19526 5.91914C4.45561 5.65879 4.87772 5.65879 5.13807 5.91914L8 8.78107L10.8619 5.91914C11.1223 5.65879 11.5444 5.65879 11.8047 5.91914C12.0651 6.17949 12.0651 6.6016 11.8047 6.86195L8 10.6667L4.19526 6.86195C3.93491 6.6016 3.93491 6.17949 4.19526 5.91914Z"></path>
                                        </svg>
                                        <div class="styled__StyledAvatarDiv profile__StyledAvatar profile-img-container">
                                            <div class="styled__StyledOverflowContainer profile-img">
                                                <div class="styled__StyledTextDiv profile-default">
                                                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 2)); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </span>

                                    <div class="styled__StyledWrapper dropdown-menu-container navbar-right">
                                        <ul class="styled__StyledDropdown dropdown-container-items">
                                            <li class="styled__StyledDropdown-li">
                                                <a title="Bewerken" id="menu-item-edit-1" class="styled__StyledLink dropdown-menu-list-a" href="/page/edit-1">Bewerken</a>
                                            </li>
                                            <li class="styled__StyledDropdown-li">
                                                <a title="Account" id="menu-item-account" class="styled__StyledLink dropdown-menu-list-a" href="/account">Account</a>
                                            </li>
                                            <li class="styled__StyledDropdown-li">
                                                <a title="Afmelden" id="menu-item-logout" class="styled__StyledLink dropdown-menu-list-a" href="user/user-logout.php">Afmelden</a>
                                            </li>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </li>

                        </ul>
                    </nav>
                </div>

            </header>

            <main id="container-dashboard" class="PlannerApp__Container">

            
@extends('components.layout.app')

@section('contenu')
    <div class="wiki-container">
        <!-- En-tête du Wiki -->
        <div class="wiki-header">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
            <h1>Wiki du Projet</h1>
            <p class="wiki-subtitle">Documentation complète du projet Blues & Boy's</p>
        </div>

        <!-- Section 1: Membres du Projet -->
        <section class="wiki-section members-section">
            <div class="section-header-wiki">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <h2>Membres du Projet</h2>
            </div>

            <div class="teams-container">
                <!-- Team Info -->
                <div class="team-group">
                    <h3 class="team-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                        Team Info
                    </h3>
                    <ul class="members-list">
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 1</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Développeur Full-Stack</span>
                        </li>
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 2</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Développeur Backend</span>
                        </li>
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 3</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Développeur Frontend</span>
                        </li>
                    </ul>
                </div>

                <!-- Team MMI -->
                <div class="team-group">
                    <h3 class="team-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M12 1v6m0 6v6"></path>
                            <path d="m4.2 4.2 4.2 4.2m5.6 5.6 4.2 4.2"></path>
                            <path d="M1 12h6m6 0h6"></path>
                            <path d="m4.2 19.8 4.2-4.2m5.6-5.6 4.2-4.2"></path>
                        </svg>
                        Team MMI
                    </h3>
                    <ul class="members-list">
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 4</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Designer UI/UX</span>
                        </li>
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 5</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Chef de Projet</span>
                        </li>
                        <li class="member-item">
                            <span class="member-name">Nom Prénom 6</span>
                            <span class="member-separator">:</span>
                            <span class="member-role">Designer Graphique</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Section 2: Vidéos -->
        <section class="wiki-section videos-section">
            <div class="section-header-wiki">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="23 7 16 12 23 17 23 7"></polygon>
                    <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                </svg>
                <h2>Vidéos du Projet</h2>
            </div>

            <div class="videos-content">
                <p class="section-description">Découvrez les vidéos de présentation et tutoriels du projet.</p>

                <div class="videos-grid">
                    <!-- Vidéo 1 -->
                    <div class="video-card">
                        <div class="video-thumbnail">
                            <iframe
                                width="100%"
                                height="315"
                                src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                title="Vidéo de présentation"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="video-info">
                            <h3>Présentation du Projet</h3>
                            <p>Une introduction complète au projet Blues & Boy's et ses fonctionnalités.</p>
                        </div>
                    </div>

                    <!-- Vidéo 2 -->
                    <div class="video-card">
                        <div class="video-thumbnail">
                            <iframe
                                width="100%"
                                height="315"
                                src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                title="Tutoriel d'utilisation"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="video-info">
                            <h3>Guide d'Utilisation</h3>
                            <p>Comment utiliser l'application et toutes ses fonctionnalités.</p>
                        </div>
                    </div>
                </div>

                <!-- Formulaire pour ajouter une vidéo -->
                <div class="add-video-section">
                    <h3>Ajouter une Vidéo</h3>
                    <form class="add-video-form" method="POST" action="#">
                        @csrf
                        <div class="form-group">
                            <label for="video-title">Titre de la vidéo</label>
                            <input type="text" id="video-title" name="title" placeholder="Entrez le titre" required>
                        </div>
                        <div class="form-group">
                            <label for="video-url">URL de la vidéo (YouTube, Vimeo, etc.)</label>
                            <input type="url" id="video-url" name="url" placeholder="https://www.youtube.com/watch?v=..." required>
                        </div>
                        <div class="form-group">
                            <label for="video-description">Description</label>
                            <textarea id="video-description" name="description" rows="4" placeholder="Décrivez la vidéo..."></textarea>
                        </div>
                        <button type="submit" class="btn-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Ajouter la Vidéo
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Section 3: Documents -->
        <section class="wiki-section documents-section">
            <div class="section-header-wiki">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <h2>Documents du Projet</h2>
            </div>

            <div class="documents-content">
                <p class="section-description">Accédez à tous les documents techniques et la documentation du projet.</p>

                <div class="documents-grid">
                    <!-- Document 1 -->
                    <div class="document-card">
                        <div class="document-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--accent-orange)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div class="document-info">
                            <h3>Cahier des Charges</h3>
                            <p class="document-meta">PDF • 2.5 MB • Dernière modification: 01/12/2025</p>
                            <p>Document détaillant les spécifications et exigences du projet.</p>
                            <a href="#" class="btn-download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Télécharger
                            </a>
                        </div>
                    </div>

                    <!-- Document 2 -->
                    <div class="document-card">
                        <div class="document-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--accent-blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div class="document-info">
                            <h3>Documentation Technique</h3>
                            <p class="document-meta">PDF • 1.8 MB • Dernière modification: 10/12/2025</p>
                            <p>Guide technique complet de l'architecture et des fonctionnalités.</p>
                            <a href="#" class="btn-download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Télécharger
                            </a>
                        </div>
                    </div>

                    <!-- Document 3 -->
                    <div class="document-card">
                        <div class="document-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div class="document-info">
                            <h3>Guide d'Installation</h3>
                            <p class="document-meta">PDF • 1.2 MB • Dernière modification: 15/12/2025</p>
                            <p>Instructions pas à pas pour installer et configurer le projet.</p>
                            <a href="#" class="btn-download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Télécharger
                            </a>
                        </div>
                    </div>

                    <!-- Document 4 -->
                    <div class="document-card">
                        <div class="document-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                        </div>
                        <div class="document-info">
                            <h3>Rapport de Projet</h3>
                            <p class="document-meta">PDF • 3.1 MB • Dernière modification: 18/12/2025</p>
                            <p>Rapport complet sur le déroulement et les résultats du projet.</p>
                            <a href="#" class="btn-download">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Télécharger
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <style>
        .wiki-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .wiki-header {
            text-align: center;
            margin-bottom: 4rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(10, 22, 40, 0.9) 0%, rgba(23, 42, 69, 0.9) 100%);
            border-radius: 12px;
            border: 1px solid rgba(255, 111, 15, 0.2);
        }

        .wiki-header svg {
            margin-bottom: 1rem;
        }

        .wiki-header h1 {
            color: var(--accent-orange);
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .wiki-subtitle {
            color: var(--text-secondary);
            font-size: 1.2rem;
        }

        .wiki-section {
            margin-bottom: 4rem;
            background: rgba(10, 22, 40, 0.4);
            padding: 2.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 111, 15, 0.2);
        }

        .section-header-wiki {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--accent-orange);
        }

        .section-header-wiki h2 {
            color: var(--text-primary);
            font-size: 2rem;
            font-weight: 600;
        }

        .section-description {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Membres Section */
        .teams-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }

        .team-group {
            background: rgba(10, 22, 40, 0.5);
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 111, 15, 0.3);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .team-group:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 111, 15, 0.2);
            border-color: var(--accent-orange);
        }

        .team-title {
            color: var(--accent-orange);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(255, 111, 15, 0.3);
        }

        .members-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .member-item {
            background: rgba(23, 42, 69, 0.3);
            padding: 1rem 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 111, 15, 0.1);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .member-item:hover {
            background: rgba(23, 42, 69, 0.5);
            border-color: rgba(255, 111, 15, 0.4);
            transform: translateX(5px);
        }

        .member-name {
            color: var(--text-primary);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .member-separator {
            color: var(--accent-orange);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .member-role {
            color: var(--accent-orange);
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Vidéos Section */
        .videos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .video-card {
            background: rgba(10, 22, 40, 0.6);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 111, 15, 0.2);
            transition: transform 0.3s;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 111, 15, 0.2);
        }

        .video-thumbnail {
            width: 100%;
            height: 315px;
            background: rgba(23, 42, 69, 0.5);
        }

        .video-thumbnail iframe {
            width: 100%;
            height: 100%;
        }

        .video-info {
            padding: 1.5rem;
        }

        .video-info h3 {
            color: var(--text-primary);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .video-info p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Formulaire Ajout Vidéo */
        .add-video-section {
            background: rgba(10, 22, 40, 0.6);
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 111, 15, 0.2);
        }

        .add-video-section h3 {
            color: var(--accent-orange);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .add-video-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            color: var(--text-primary);
            font-weight: 500;
            font-size: 1rem;
        }

        .form-group input,
        .form-group textarea {
            background: rgba(23, 42, 69, 0.5);
            border: 1px solid rgba(255, 111, 15, 0.2);
            border-radius: 8px;
            padding: 0.875rem;
            color: var(--text-primary);
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
        }

        .btn-submit {
            background: var(--accent-orange);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.3s, transform 0.2s;
            align-self: flex-start;
        }

        .btn-submit:hover {
            background: #d66000;
            transform: scale(1.05);
        }

        /* Documents Section */
        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .document-card {
            background: rgba(10, 22, 40, 0.6);
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 111, 15, 0.2);
            display: flex;
            gap: 1.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 111, 15, 0.2);
            border-color: var(--accent-orange);
        }

        .document-icon {
            flex-shrink: 0;
        }

        .document-info {
            flex: 1;
        }

        .document-info h3 {
            color: var(--text-primary);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .document-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .document-info > p {
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: var(--accent-orange);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-download:hover {
            background: #d66000;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .wiki-container {
                padding: 2rem 1rem;
            }

            .wiki-header h1 {
                font-size: 2rem;
            }

            .teams-container,
            .videos-grid,
            .documents-grid {
                grid-template-columns: 1fr;
            }

            .document-card {
                flex-direction: column;
                text-align: center;
            }

            .member-item {
                font-size: 0.95rem;
            }
        }
    </style>
@endsection


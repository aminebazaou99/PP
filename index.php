<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRM-RSK • Système de Réclamation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Space+Grotesk:wght@500;600&amp;display=swap');
        
        :root {
            --primary: 234 179 8;
        }
        
        .tail-container {
            font-family: 'Inter', system_ui, sans-serif;
        }
        
        .logo-font {
            font-family: 'Space Grotesk', sans-serif;
        }

        .nav-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link:hover {
            transform: translateX(8px);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        .status-dot {
            animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .sidebar {
            transition: width 0.3s ease;
        }

        .modal {
            animation: modalPop 0.3s ease forwards;
        }
        
        @keyframes modalPop {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(40px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .table-row {
            transition: background-color 0.2s ease;
        }
        
        .table-row:hover {
            background-color: #f8fafc;
        }

        .srm-logo {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-active {
            background-color: #eff6ff;
            border-left: 4px solid #1e40af;
            color: #1e40af;
            font-weight: 600;
        }
    </style>
</head>
<body class="tail-container bg-slate-50 text-slate-700">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <div id="sidebar" class="sidebar cursor-pointer w-72 bg-white border-r border-slate-200 flex flex-col shadow-xl z-50">
            <!-- Logo -->
            <div class="px-8 pt-8 pb-6 border-b border-slate-100 flex items-center gap-x-3">
                <div class="w-11 h-11 bg-blue-600 rounded-2xl flex items-center justify-center shadow-inner relative">
                    <div class="w-6 h-6 bg-white rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-laptop-code text-blue-600 text-xl"></i>
                    </div>
                    <div class="absolute -top-1 -right-1 w-5 h-5 bg-emerald-400 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow">S</div>
                </div>
                <div>
                    <span class="logo-font text-4xl font-semibold tracking-tighter srm-logo">SRM</span>
                    <span class="block text-[10px] text-slate-400 -mt-1 tracking-[2px]">RSK</span>
                </div>
            </div>
            
            <div class="px-3 pt-6">
                <!-- User Info -->
                <div onclick="switchRole()" id="user-pill" 
                     class="mx-3 px-4 py-3 bg-slate-50 hover:bg-slate-100 rounded-3xl flex items-center gap-x-3 cursor-pointer transition-colors">
                    <div id="user-avatar" 
                         class="w-9 h-9 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center font-semibold text-lg shadow-inner">AD</div>
                    <div class="flex-1">
                        <div id="user-name" class="font-semibold text-sm">Ahmed Diop</div>
                        <div id="user-role" class="text-xs text-emerald-600 font-medium">Administrateur</div>
                    </div>
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                </div>
            </div>

            <!-- Menu -->
            <div class="px-6 mt-8 text-xs font-medium tracking-widest text-slate-400 mb-2">PRINCIPAL</div>
            
            <div class="flex-1 overflow-y-auto px-3 space-y-1" id="sidebar-menu">
                <!-- Populated by JS -->
            </div>

            <div class="mt-auto border-t border-slate-100 p-4">
                <div onclick="logout()" 
                     class="flex items-center justify-center gap-x-2 text-slate-500 hover:text-red-500 hover:bg-red-50 py-3 px-4 rounded-3xl cursor-pointer transition-all text-sm font-medium">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Déconnexion</span>
                </div>
            </div>
            
            <div class="text-[10px] text-center text-slate-300 pb-4">
                SRM-RSK v2.4.1 • Rabat-Salé-Kénitra
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- TOP NAV -->
            <nav class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between shadow-sm z-30">
                <div class="flex items-center gap-x-6">
                    <button onclick="toggleSidebar()" 
                            class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-2xl transition-colors lg:hidden">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    
                    <div class="relative w-80">
                        <input id="global-search" 
                               onkeyup="if(event.key === 'Enter') handleSearch()"
                               type="text" 
                               placeholder="Rechercher une réclamation, matériel..." 
                               class="w-full bg-slate-100 border border-transparent focus:border-blue-200 h-11 pl-11 rounded-3xl text-sm outline-none transition-all">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-x-6">
                    <!-- Role switcher -->
                    <div onclick="showRoleModal()" 
                         class="flex items-center gap-x-2 bg-slate-100 hover:bg-slate-200 cursor-pointer px-5 h-9 rounded-3xl text-xs font-semibold transition-colors">
                        <div id="top-role-badge" 
                             class="px-3 py-0.5 bg-blue-100 text-blue-700 rounded-3xl text-[10px] font-bold">ADMIN</div>
                        <span id="top-user-name" class="text-slate-600">Ahmed Diop</span>
                    </div>
                    
                    <!-- Notifications -->
                    <div onclick="toggleNotifications()" class="relative cursor-pointer">
                        <div class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-2xl transition-colors">
                            <i class="fa-solid fa-bell text-xl"></i>
                        </div>
                        <div id="notif-count" 
                             class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center">3</div>
                    </div>
                    
                    <!-- Messages -->
                    <div class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-2xl transition-colors cursor-pointer">
                        <i class="fa-solid fa-envelope text-xl"></i>
                    </div>
                    
                    <div class="h-7 w-px bg-slate-200"></div>
                    
                    <!-- Current date -->
                    <div class="text-xs">
                        <div class="font-mono text-slate-400">12 AVR 2025</div>
                        <div class="text-emerald-500 text-[10px] font-medium">SAMEDI</div>
                    </div>
                    
                    <div onclick="showProfileModal()" class="flex items-center gap-x-3 cursor-pointer">
                        <div class="text-right">
                            <div class="text-sm font-semibold leading-none">Ahmed Diop</div>
                            <div class="text-emerald-600 text-xs">En ligne</div>
                        </div>
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-inner text-sm font-bold">AD</div>
                    </div>
                </div>
            </nav>
            
            <!-- PAGE CONTENT -->
            <div class="flex-1 overflow-auto" id="main-content">
                <!-- DASHBOARD ADMIN - DEFAULT -->
                <div id="page-dashboard" class="p-8">
                    <!-- Header -->
                    <div class="flex items-end justify-between mb-8">
                        <div>
                            <span class="px-4 py-1.5 text-xs font-semibold bg-blue-100 text-blue-700 rounded-3xl">Bienvenue à nouveau</span>
                            <h1 class="text-4xl font-semibold text-slate-800 mt-3">Tableau de bord</h1>
                            <p class="text-slate-500 mt-1">Vue d'ensemble du système SRM-RSK</p>
                        </div>
                        
                        <div class="flex items-center gap-x-3">
                            <button onclick="exportReport()" 
                                    class="flex items-center gap-x-2 px-6 py-3 bg-white border border-slate-300 hover:border-slate-400 rounded-3xl text-sm font-semibold transition-all active:scale-95">
                                <i class="fa-solid fa-download"></i>
                                <span>Exporter</span>
                            </button>
                            
                            <button onclick="newTicket()" 
                                    class="flex items-center gap-x-2 px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-3xl text-sm font-semibold transition-all active:scale-95 shadow-lg shadow-blue-200">
                                <i class="fa-solid fa-plus"></i>
                                <span>Nouvelle réclamation</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Stat 1 -->
                        <div class="bg-white rounded-3xl p-6 card-hover border border-slate-100">
                            <div class="flex justify-between">
                                <div>
                                    <div class="text-xs uppercase tracking-widest text-slate-400">Réclamations</div>
                                    <div id="stat-total" class="text-5xl font-semibold text-slate-800 mt-2">142</div>
                                    <div class="flex items-center gap-x-2 text-emerald-500 text-sm mt-6">
                                        <i class="fa-solid fa-arrow-trend-up"></i>
                                        <span class="font-medium">+18 cette semaine</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 bg-blue-100 rounded-3xl flex items-center justify-center text-4xl text-blue-500">
                                    <i class="fa-solid fa-ticket"></i>
                                </div>
                            </div>
                            <div class="mt-8 h-2 bg-slate-100 rounded-3xl overflow-hidden">
                                <div class="h-2 w-[65%] bg-blue-500 rounded-3xl"></div>
                            </div>
                        </div>
                        
                        <!-- Stat 2 -->
                        <div class="bg-white rounded-3xl p-6 card-hover border border-slate-100">
                            <div class="flex justify-between">
                                <div>
                                    <div class="text-xs uppercase tracking-widest text-slate-400">En cours</div>
                                    <div id="stat-progress" class="text-5xl font-semibold text-amber-500 mt-2">37</div>
                                    <div class="flex items-center gap-x-2 text-amber-500 text-sm mt-6">
                                        <i class="fa-solid fa-clock"></i>
                                        <span class="font-medium">À traiter aujourd'hui</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 bg-amber-100 rounded-3xl flex items-center justify-center text-4xl text-amber-500">
                                    <i class="fa-solid fa-screwdriver-wrench"></i>
                                </div>
                            </div>
                            <div onclick="navigateTo('tickets')" 
                                 class="mt-8 text-xs flex items-center justify-center border border-amber-200 hover:bg-amber-50 text-amber-500 py-3 rounded-3xl cursor-pointer">
                                VOIR TOUT
                            </div>
                        </div>
                        
                        <!-- Stat 3 -->
                        <div class="bg-white rounded-3xl p-6 card-hover border border-slate-100">
                            <div class="flex justify-between">
                                <div>
                                    <div class="text-xs uppercase tracking-widest text-slate-400">Résolus</div>
                                    <div id="stat-resolved" class="text-5xl font-semibold text-emerald-500 mt-2">89</div>
                                    <div class="flex items-center gap-x-2 text-emerald-500 text-sm mt-6">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span class="font-medium">Taux : 78%</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 bg-emerald-100 rounded-3xl flex items-center justify-center text-4xl text-emerald-500">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            </div>
                            <div class="mt-6 grid grid-cols-7 gap-1">
                                <div class="h-5 bg-emerald-400 rounded"></div>
                                <div class="h-5 bg-emerald-400 rounded"></div>
                                <div class="h-5 bg-emerald-400 rounded"></div>
                                <div class="h-5 bg-emerald-300 rounded"></div>
                                <div class="h-5 bg-emerald-500 rounded"></div>
                                <div class="h-5 bg-emerald-500 rounded"></div>
                                <div class="h-5 bg-emerald-600 rounded"></div>
                            </div>
                        </div>
                        
                        <!-- Stat 4 -->
                        <div class="bg-white rounded-3xl p-6 card-hover border border-slate-100 relative overflow-hidden">
                            <div class="flex justify-between">
                                <div>
                                    <div class="text-xs uppercase tracking-widest text-slate-400">Matériels</div>
                                    <div class="text-5xl font-semibold text-slate-800 mt-2">421</div>
                                    <div class="text-xs text-red-400 mt-8 flex items-center gap-1">
                                        <span class="px-2 py-px bg-red-100 text-red-500 rounded">4 en panne</span>
                                    </div>
                                </div>
                                <div class="w-14 h-14 bg-purple-100 rounded-3xl flex items-center justify-center text-4xl text-purple-500">
                                    <i class="fa-solid fa-computer"></i>
                                </div>
                            </div>
                            
                            <div class="absolute bottom-6 right-6 text-[80px] font-black text-slate-100/80 logo-font">PC</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mt-8">
                        
                        
                        <!-- Recent tickets -->
                        <div class="xl:col-span-4 bg-white rounded-3xl p-7 border border-slate-100 flex flex-col">
                            <div class="font-semibold mb-4 flex items-center justify-between">
                                <span>Récentes</span>
                                <span onclick="navigateTo('tickets')" class="text-blue-600 text-xs cursor-pointer hover:underline">Toutes →</span>
                            </div>
                            
                            <div id="recent-tickets" class="flex-1 space-y-4 overflow-auto text-sm">
                                <!-- JS injected -->
                            </div>
                            
                            <button onclick="navigateTo('new-ticket')" 
                                    class="mt-6 w-full py-4 text-sm border border-dashed border-slate-300 hover:border-blue-300 text-slate-400 hover:text-blue-400 rounded-3xl transition-colors flex items-center justify-center gap-x-2">
                                <i class="fa-solid fa-plus"></i>
                                <span>Ajouter une réclamation</span>
                            </button>
                        </div>
                        
                        <!-- Status breakdown -->
                        <div class="xl:col-span-5 bg-white rounded-3xl p-7 border border-slate-100">
                            <div class="font-semibold mb-6">Répartition par statut</div>
                            <canvas id="statusChart" class="max-h-64"></canvas>
                        </div>
                        
                        <!-- Quick actions -->
                        <div class="xl:col-span-7 bg-white rounded-3xl p-7 border border-slate-100">
                            <div class="font-semibold mb-6">Actions rapides</div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div onclick="navigateTo('new-ticket')" 
                                     class="bg-slate-50 hover:bg-blue-50 border border-transparent hover:border-blue-200 rounded-3xl p-6 flex flex-col items-center justify-center text-center cursor-pointer transition-all">
                                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-bug text-3xl"></i>
                                    </div>
                                    <div class="font-semibold text-sm">Déclarer un problème</div>
                                    <div class="text-xs text-slate-500 mt-1">Matériel / Logiciel</div>
                                </div>
                                
                                <div onclick="navigateTo('inventory')" 
                                     class="bg-slate-50 hover:bg-violet-50 border border-transparent hover:border-violet-200 rounded-3xl p-6 flex flex-col items-center justify-center text-center cursor-pointer transition-all">
                                    <div class="w-12 h-12 bg-violet-100 text-violet-600 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-hard-drive text-3xl"></i>
                                    </div>
                                    <div class="font-semibold text-sm">Gérer les matériels</div>
                                    <div class="text-xs text-slate-500 mt-1">Inventaire</div>
                                </div>
                                
                                <div onclick="navigateTo('users')" 
                                     class="bg-slate-50 hover:bg-amber-50 border border-transparent hover:border-amber-200 rounded-3xl p-6 flex flex-col items-center justify-center text-center cursor-pointer transition-all">
                                    <div class="w-12 h-12 bg-amber-100 text-amber-500 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-users text-3xl"></i>
                                    </div>
                                    <div class="font-semibold text-sm">Gestion utilisateurs</div>
                                    <div class="text-xs text-slate-500 mt-1">Team</div>
                                </div>
                                
                                <div onclick="navigateTo('reports')" 
                                     class="bg-slate-50 hover:bg-teal-50 border border-transparent hover:border-teal-200 rounded-3xl p-6 flex flex-col items-center justify-center text-center cursor-pointer transition-all">
                                    <div class="w-12 h-12 bg-teal-100 text-teal-500 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-chart-pie text-3xl"></i>
                                    </div>
                                    <div class="font-semibold text-sm">Rapports &amp; Stats</div>
                                    <div class="text-xs text-slate-500 mt-1">PDF / XLS</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- PAGE : TICKETS LIST -->
                <div id="page-tickets" class="p-8 hidden">
                    <div class="flex justify-between items-center mb-8">
                        <h1 class="text-3xl font-semibold">Réclamations</h1>
                        
                        <div class="flex items-center gap-x-4">
                            <div class="flex border border-slate-200 rounded-3xl text-sm overflow-hidden">
                                <div onclick="filterTickets(this)" data-filter="all" 
                                     class="px-6 py-3 bg-white hover:bg-slate-50 cursor-pointer border-r border-slate-200 active-filter">Toutes</div>
                                <div onclick="filterTickets(this)" data-filter="pending" 
                                     class="px-6 py-3 bg-white hover:bg-slate-50 cursor-pointer border-r border-slate-200">En attente</div>
                                <div onclick="filterTickets(this)" data-filter="inprogress" 
                                     class="px-6 py-3 bg-white hover:bg-slate-50 cursor-pointer">En cours</div>
                            </div>
                            
                            <button onclick="newTicket()" 
                                    class="px-6 py-3 bg-blue-600 text-white rounded-3xl flex items-center gap-x-2 text-sm font-medium">
                                <i class="fa-solid fa-circle-plus"></i>
                                <span>Nouvelle</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-3xl shadow">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">ID</th>
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">DESCRIPTION</th>
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">TYPE</th>
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">ASSIGNÉ À</th>
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">DATE</th>
                                    <th class="py-6 px-8 text-left font-medium text-xs text-slate-400">STATUT</th>
                                    <th class="py-6 px-8 w-10"></th>
                                </tr>
                            </thead>
                            <tbody id="tickets-table-body" class="text-sm divide-y">
                                <!-- JS populated -->
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- PAGE : NEW TICKET -->
                <div id="page-new-ticket" class="p-8 hidden max-w-2xl mx-auto">
                    <div class="bg-white rounded-3xl shadow-xl p-10">
                        <h2 class="text-3xl font-semibold text-center mb-2">Déclarer un problème</h2>
                        <p class="text-slate-400 text-center mb-10">Remplissez le formulaire ci-dessous</p>
                        
                        <form onsubmit="submitTicket(event)" class="space-y-8">
                            <div>
                                <label class="block text-xs font-medium mb-2 text-slate-500">TYPE DE PROBLÈME</label>
                                <div class="grid grid-cols-3 gap-4">
                                    <label onclick="selectType(this)" class="type-option border-2 border-transparent bg-slate-50 hover:bg-white flex flex-col items-center justify-center py-6 rounded-3xl cursor-pointer transition-all active:scale-95">
                                        <i class="fa-solid fa-computer text-4xl text-slate-300 mb-4"></i>
                                        <span class="font-medium text-sm">Matériel</span>
                                    </label>
                                    <label onclick="selectType(this)" class="type-option border-2 border-transparent bg-slate-50 hover:bg-white flex flex-col items-center justify-center py-6 rounded-3xl cursor-pointer transition-all active:scale-95">
                                        <i class="fa-solid fa-wifi text-4xl text-slate-300 mb-4"></i>
                                        <span class="font-medium text-sm">Réseau</span>
                                    </label>
                                    <label onclick="selectType(this)" class="type-option border-2 border-blue-500 bg-white flex flex-col items-center justify-center py-6 rounded-3xl cursor-pointer transition-all active:scale-95">
                                        <i class="fa-solid fa-laptop-code text-4xl text-blue-500 mb-4"></i>
                                        <span class="font-medium text-sm">Logiciel</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-medium mb-2 text-slate-500">MATÉRIEL CONCERNÉ</label>
                                    <select id="hardware-select" class="w-full h-12 border border-slate-200 focus:border-blue-300 rounded-3xl px-6 outline-none text-sm">
                                        <option value="">Sélectionnez...</option>
                                        <option value="PC-2381">PC-2381 - Dell Optiplex</option>
                                        <option value="IMP-114">IMP-114 - Imprimante HP</option>
                                        <option value="SRV-09">SRV-09 - Serveur local</option>
                                        <option value="LAP-442">LAP-442 - Lenovo Thinkpad</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium mb-2 text-slate-500">NIVEAU D'URGENCE</label>
                                    <div class="flex border border-slate-200 rounded-3xl overflow-hidden text-sm">
                                        <button type="button" onclick="setPriority(this)" 
                                                class="flex-1 py-4 bg-white hover:bg-red-50 text-red-400 font-medium">Élevée</button>
                                        <button type="button" onclick="setPriority(this)" 
                                                class="flex-1 py-4 bg-amber-50 text-amber-500 font-medium border-x border-slate-200">Moyenne</button>
                                        <button type="button" onclick="setPriority(this)" 
                                                class="flex-1 py-4 bg-white hover:bg-emerald-50 text-emerald-400 font-medium">Basse</button>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-medium mb-2 text-slate-500">DESCRIPTION DU PROBLÈME</label>
                                <textarea id="ticket-desc" rows="5" 
                                    class="w-full border border-slate-200 focus:border-blue-300 rounded-3xl px-6 py-5 outline-none resize-none"
                                    placeholder="Expliquez le problème en détail..."></textarea>
                            </div>
                            
                            <div class="flex items-center justify-between pt-4">
                                <button type="button" onclick="navigateTo('dashboard')" 
                                        class="px-10 py-4 text-slate-400 hover:text-slate-600 font-medium flex items-center gap-x-2">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span>Annuler</span>
                                </button>
                                
                                <button type="submit"
                                        class="px-14 py-4 bg-blue-600 text-white rounded-3xl font-semibold flex items-center gap-x-3 shadow-lg shadow-blue-500/30">
                                    <span>ENVOYER LA RÉCLAMATION</span>
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- PAGE : USERS -->
                <div id="page-users" class="p-8 hidden">
                    <div class="flex justify-between mb-8 items-baseline">
                        <div class="flex items-center gap-x-4">
                            <h1 class="font-semibold text-3xl">Utilisateurs</h1>
                            <div class="px-5 py-2 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-3xl">18 actifs</div>
                        </div>
                        
                        <button onclick="showAddUserModal()" 
                                class="px-5 py-3 bg-slate-900 text-white flex items-center gap-x-2 rounded-3xl text-sm">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Ajouter un utilisateur</span>
                        </button>
                    </div>
                    
                    <div class="bg-white rounded-3xl">
                        <div class="p-2">
                            <table class="w-full">
                                <thead class="bg-slate-50 text-xs">
                                    <tr>
                                        <th class="text-left pl-10 py-5 font-medium">Nom</th>
                                        <th class="text-left py-5 font-medium">Rôle</th>
                                        <th class="text-left py-5 font-medium">Email</th>
                                        <th class="text-left py-5 font-medium">Dernier accès</th>
                                        <th class="w-40"></th>
                                    </tr>
                                </thead>
                                <tbody id="users-table" class="text-sm">
                                    <!-- populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- PAGE : INVENTORY -->
                <div id="page-inventory" class="p-8 hidden">
                    <h1 class="font-semibold text-3xl mb-8">Gestion des matériels</h1>
                    
                    <div class="bg-white rounded-3xl p-8">
                        <div class="flex justify-between mb-6">
                            <input type="text" id="inventory-search" placeholder="Filtrer le matériel..." 
                                   class="border border-slate-200 rounded-3xl px-6 h-12 w-72 text-sm outline-none focus:border-blue-300" 
                                   onkeyup="filterInventory()">
                            <button onclick="showAddHardwareModal()" 
                                    class="px-8 text-sm flex items-center gap-x-2 bg-slate-800 text-white rounded-3xl">
                                <i class="fa-solid fa-plus"></i>
                                <span>Ajouter matériel</span>
                            </button>
                        </div>
                        
                        <div id="inventory-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Populated by JS -->
                        </div>
                    </div>
                </div>
                
                <!-- PAGE : INTERVENTIONS -->
                <div id="page-interventions" class="p-8 hidden">
                    <h1 class="text-3xl font-semibold mb-6">Interventions techniques</h1>
                    <div class="bg-white rounded-3xl overflow-hidden">
                        <div class="p-8 border-b flex justify-between items-center">
                            <div class="font-medium">Liste des interventions planifiées</div>
                            <div class="text-xs px-6 py-3 bg-teal-100 text-teal-700 rounded-3xl">5 en cours</div>
                        </div>
                        
                        <div id="intervention-list" class="divide-y">
                            <!-- JS injected -->
                        </div>
                    </div>
                </div>
                
                <!-- PAGE : REPORTS -->
                <div id="page-reports" class="p-8 hidden">
                    <h1 class="text-3xl font-semibold mb-2">Rapports analytiques</h1>
                    <p class="text-slate-400 mb-8">Statistiques détaillées et export</p>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="flex justify-between items-center mb-8">
                                <span class="font-semibold">Tickets par mois</span>
                                <select class="text-xs border-0 bg-slate-100 rounded-3xl py-2 px-4 outline-none">
                                    <option>2025</option>
                                    <option selected>2024</option>
                                </select>
                            </div>
                            <canvas id="reportChart1" height="130"></canvas>
                        </div>
                        
                        <div class="bg-white p-8 rounded-3xl">
                            <div class="font-semibold mb-6">Répartition par département</div>
                            <div class="flex items-center justify-center h-72">
                                <canvas id="reportChart2"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 bg-white rounded-3xl p-8">
                        <div class="flex justify-between items-center">
                            <div class="font-medium">Derniers rapports générés</div>
                            <button onclick="fakeExport()" 
                                    class="text-xs flex items-center px-7 py-3 border border-slate-400 text-slate-500 hover:text-slate-700 rounded-3xl gap-x-2">
                                <i class="fa-solid fa-file-export"></i>
                                <span>Exporter tout en XLS</span>
                            </button>
                        </div>
                        
                        <div class="mt-8 space-y-4">
                            <div class="flex items-center justify-between border border-slate-100 rounded-3xl px-7 py-6 text-sm">
                                <div class="flex items-center gap-x-6">
                                    <i class="fa-solid fa-file-pdf text-red-400 text-3xl"></i>
                                    <div>
                                        <div class="font-medium">Rapport mensuel - Mars 2025</div>
                                        <div class="text-xs text-slate-400">Généré le 03 avril 2025 • 18 pages</div>
                                    </div>
                                </div>
                                <button onclick="fakeExport()" class="px-5 py-2 text-xs border border-slate-300 rounded-3xl">Télécharger</button>
                            </div>
                            <div class="flex items-center justify-between border border-slate-100 rounded-3xl px-7 py-6 text-sm">
                                <div class="flex items-center gap-x-6">
                                    <i class="fa-solid fa-file-excel text-emerald-400 text-3xl"></i>
                                    <div>
                                        <div class="font-medium">Inventaire complet des actifs IT</div>
                                        <div class="text-xs text-slate-400">Généré le 28 mars 2025 • 4 feuilles</div>
                                    </div>
                                </div>
                                <button onclick="fakeExport()" class="px-5 py-2 text-xs border border-slate-300 rounded-3xl">Télécharger</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- TECHNICIAN DASHBOARD -->
                <div id="page-tech-dashboard" class="p-8 hidden">
                    <div class="max-w-md mx-auto bg-white rounded-3xl p-8 text-center shadow">
                        <div class="mx-auto w-20 h-20 bg-orange-100 text-orange-400 rounded-3xl flex items-center justify-center text-5xl mb-6">
                            👷
                        </div>
                        <h2 class="text-2xl font-semibold">Tableau de bord Technicien</h2>
                        <p class="text-slate-500 mt-3">Bonjour Youssef ! Vous avez <span class="font-semibold text-orange-500">7</span> interventions aujourd'hui.</p>
                        
                        <div class="my-10 space-y-6">
                            <div class="flex justify-between items-center border border-dashed border-orange-200 rounded-3xl p-5">
                                <div class="text-left">
                                    <div class="text-xs text-orange-400">URGENT</div>
                                    <div class="font-medium">PC-2381 ne démarre plus</div>
                                </div>
                                <div>
                                    <span class="inline-flex items-center px-5 py-2 text-xs font-medium bg-orange-100 text-orange-600 rounded-3xl">Commencer</span>
                                </div>
                            </div>
                            
                            <div class="h-px bg-slate-100"></div>
                            
                            <div onclick="markDone(this)" class="cursor-pointer flex gap-x-4 items-center p-3 rounded-2xl hover:bg-slate-50">
                                <div class="flex-1 text-left">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-slate-400">LAP-442</span>
                                        <span class="text-teal-400">14:30</span>
                                    </div>
                                    <div class="text-sm font-medium text-slate-600">Mise à jour Windows bloquée</div>
                                </div>
                                <i onclick="event.stopImmediatePropagation();markDone(this)" class="fa-solid fa-check-circle text-3xl text-teal-300"></i>
                            </div>
                        </div>
                        
                        <button onclick="navigateTo('interventions')" 
                                class="w-full py-6 bg-orange-500 text-white font-medium rounded-3xl">Voir mon planning</button>
                    </div>
                </div>
                
                <!-- EMPLOYEE DASHBOARD -->
                <div id="page-employee-dashboard" class="p-8 hidden">
                    <div class="bg-white max-w-lg mx-auto rounded-3xl p-10">
                        <div class="flex justify-center mb-6">
                            <div class="px-6 py-2 bg-blue-50 text-blue-700 font-medium text-sm rounded-3xl">Mon espace employé</div>
                        </div>
                        
                        <h2 class="text-center text-3xl font-semibold text-slate-700">Bonjour Fatima,</h2>
                        <p class="text-center text-slate-400 text-sm mt-2">Voici l'état de vos réclamations</p>
                        
                        <div class="mt-12 flex justify-center gap-8">
                            <div class="text-center">
                                <div class="text-6xl font-semibold text-blue-500">2</div>
                                <div class="text-xs tracking-widest mt-3">EN ATTENTE</div>
                            </div>
                            <div class="h-12 w-px bg-slate-100"></div>
                            <div class="text-center">
                                <div class="text-6xl font-semibold text-emerald-500">4</div>
                                <div class="text-xs tracking-widest mt-3 text-emerald-500">RÉSOLUES</div>
                            </div>
                        </div>
                        
                        <div class="mt-16">
                            <div class="text-xs font-medium mb-4 text-slate-400 px-1">MES DERNIÈRES RÉCLAMATIONS</div>
                            <div class="space-y-3">
                                <div class="px-5 py-4 border border-slate-100 rounded-3xl flex justify-between items-center">
                                    <div>Imprimante HS salle 12</div>
                                    <div class="text-xs px-6 py-2 bg-emerald-100 text-emerald-700 rounded-3xl">Résolu</div>
                                </div>
                                <div class="px-5 py-4 border border-slate-100 rounded-3xl flex justify-between items-center">
                                    <div>Problème connexion WiFi</div>
                                    <div class="text-xs px-6 py-2 bg-amber-100 text-amber-600 rounded-3xl">En cours</div>
                                </div>
                            </div>
                        </div>
                        
                        <button onclick="navigateTo('new-ticket')" 
                                class="mt-12 w-full h-16 text-lg bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-3xl font-medium shadow-inner">Faire une nouvelle déclaration</button>
                    </div>
                </div>
            </div>
            
            <!-- FOOTER BAR -->
            <div class="h-11 bg-white border-t text-xs flex items-center px-8 text-slate-400 justify-between text-[10px]">
                <div>Société Régionale Multiservices Rabat - Salé - Kénitra</div>
                <div class="flex items-center gap-x-8">
                    <a href="#" onclick="navigateTo('dashboard');return false" class="hover:text-slate-600">Accueil</a>
                    <a href="#" onclick="navigateTo('tickets');return false" class="hover:text-slate-600">Réclamations</a>
                    <a href="#" onclick="navigateTo('reports');return false" class="hover:text-slate-600">Rapports</a>
                    <div class="w-px h-3 bg-slate-300"></div>
                    <div class="flex items-center gap-x-1 text-emerald-400">
                        <div class="w-2 h-2 bg-emerald-400 animate-pulse rounded-full"></div>
                        <span class="font-medium">Système en ligne</span>
                    </div>
                </div>
                <div>© 2025 SRM-RSK</div>
            </div>
        </div>
    </div>
    
    <!-- NOTIFICATIONS DRAWER -->
    <div onclick="if(event.target.id === 'notif-drawer') toggleNotifications()" id="notif-drawer" 
         class="hidden fixed inset-0 bg-black/60 z-[999] flex justify-end">
        <div onclick="event.stopImmediatePropagation()" 
             class="bg-white w-96 h-full shadow-2xl translate-x-0 transition-transform overflow-hidden">
            <div class="px-6 h-16 border-b flex items-center justify-between font-medium">
                <span>Notifications</span>
                <span onclick="toggleNotifications()" class="text-xs cursor-pointer text-blue-500">Fermer</span>
            </div>
            
            <div class="p-2 overflow-auto h-full">
                <div class="px-4 py-5 hover:bg-slate-50 rounded-3xl flex gap-4">
                    <div class="shrink-0 w-7 h-7 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center">!</div>
                    <div class="flex-1">
                        <div class="text-xs font-medium text-blue-500">URGENT</div>
                        <div class="text-sm">Le serveur de fichiers est hors service depuis 25 minutes.</div>
                        <div class="text-xs text-slate-400 mt-4">il y a 8 min</div>
                    </div>
                </div>
                
                <div class="px-4 py-5 hover:bg-slate-50 rounded-3xl flex gap-4">
                    <div class="shrink-0 w-7 h-7 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm">Réclamation #TKT-3921 a été marquée comme résolue par Youssef.</div>
                        <div class="text-xs text-slate-400 mt-4">il y a 47 min</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ADD USER MODAL -->
    <div onclick="if(event.target.id==='add-user-modal') hideAddUserModal()" id="add-user-modal" 
         class="hidden fixed inset-0 bg-black/70 z-[9999] flex items-center justify-center">
        <div class="modal bg-white rounded-3xl w-full max-w-lg mx-4 overflow-hidden">
            <div class="px-8 pt-8 pb-6 border-b">
                <span class="font-semibold text-xl">Ajouter un utilisateur</span>
            </div>
            
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs block mb-2">Prénom &amp; Nom</label>
                        <input id="modal-name" type="text" value="Omar Benali" 
                               class="w-full h-12 border border-slate-200 rounded-3xl px-6 outline-none text-sm">
                    </div>
                    <div>
                        <label class="text-xs block mb-2">Rôle</label>
                        <select id="modal-role" class="w-full h-12 border border-slate-200 rounded-3xl px-6 outline-none text-sm">
                            <option value="Employé">Employé</option>
                            <option value="Technicien" selected>Technicien</option>
                            <option value="Administrateur">Administrateur</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="text-xs block mb-2">Adresse email professionnelle</label>
                    <input id="modal-email" type="email" value="omar.benali@srm.ma" 
                           class="w-full h-12 border border-slate-200 rounded-3xl px-6 outline-none text-sm">
                </div>
                
                <div class="flex gap-4">
                    <button onclick="hideAddUserModal()" 
                            class="flex-1 py-6 text-slate-400 font-medium border border-slate-200 rounded-3xl">ANNULER</button>
                    <button onclick="addNewUser()" 
                            class="flex-1 py-6 bg-slate-900 text-white font-medium rounded-3xl">AJOUTER</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- PROFILE MODAL -->
    <div onclick="if(event.target.id === 'profile-modal') hideProfileModal()" id="profile-modal" 
         class="hidden fixed inset-0 z-[9999] bg-black/60 flex items-center justify-center">
        <div onclick="event.stopImmediatePropagation()" 
             class="modal bg-white w-80 rounded-3xl shadow-2xl">
            <div class="pt-8 px-6">
                <div class="flex justify-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-400 to-indigo-600 text-white rounded-3xl flex items-center justify-center text-5xl font-light shadow-inner">AD</div>
                </div>
                <div class="text-center mt-6">
                    <div class="font-semibold">Ahmed Diop</div>
                    <div class="text-xs text-emerald-500">Administrateur système</div>
                </div>
            </div>
            
            <div class="px-5 py-8 mt-6 border-t text-sm space-y-1">
                <div onclick="hideProfileModal()" class="px-5 py-4 hover:bg-slate-100 rounded-3xl flex items-center gap-x-4 cursor-pointer">
                    <i class="fa-solid fa-user w-5"></i>
                    <span>Mon profil</span>
                </div>
                <div onclick="hideProfileModal()" class="px-5 py-4 hover:bg-slate-100 rounded-3xl flex items-center gap-x-4 cursor-pointer">
                    <i class="fa-solid fa-gear w-5"></i>
                    <span>Paramètres</span>
                </div>
                <div onclick="hideProfileModal()" class="px-5 py-4 hover:bg-slate-100 rounded-3xl flex items-center gap-x-4 cursor-pointer">
                    <i class="fa-solid fa-key w-5"></i>
                    <span>Changer mot de passe</span>
                </div>
                <div onclick="logout()" class="px-5 py-4 hover:bg-red-50 text-red-500 rounded-3xl flex items-center gap-x-4 cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                    <span>Se déconnecter</span>
                </div>
            </div>
            
            <div class="px-6 py-5 text-xs text-center text-slate-400 border-t">
                SRM-RSK © 2025
            </div>
        </div>
    </div>
    
    <!-- ROLE SWITCH MODAL -->
    <div onclick="if(event.target.id==='role-modal') hideRoleModal()" id="role-modal" 
         class="hidden fixed inset-0 bg-black/60 z-[99999] flex items-center justify-center">
        <div onclick="event.stopImmediatePropagation()" 
             class="modal bg-white rounded-3xl max-w-xs w-full">
            <div class="p-6">
                <div class="uppercase text-xs font-bold text-slate-400 mb-4 px-2">Changer de vue</div>
                
                <div onclick="switchToRole(0);hideRoleModal()" class="role-option flex items-center gap-x-4 p-4 rounded-3xl cursor-pointer hover:bg-blue-50 mb-2">
                    <div class="w-9 h-9 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-xl">👨‍💼</div>
                    <div>
                        <div class="font-semibold">Administrateur</div>
                        <div class="text-xs text-slate-500">Accès complet</div>
                    </div>
                </div>
                
                <div onclick="switchToRole(1);hideRoleModal()" class="role-option flex items-center gap-x-4 p-4 rounded-3xl cursor-pointer hover:bg-orange-50 mb-2">
                    <div class="w-9 h-9 bg-orange-500 text-white rounded-2xl flex items-center justify-center text-xl">🔧</div>
                    <div>
                        <div class="font-semibold">Technicien</div>
                        <div class="text-xs text-slate-500">Gestion des interventions</div>
                    </div>
                </div>
                
                <div onclick="switchToRole(2);hideRoleModal()" class="role-option flex items-center gap-x-4 p-4 rounded-3xl cursor-pointer hover:bg-purple-50">
                    <div class="w-9 h-9 bg-purple-500 text-white rounded-2xl flex items-center justify-center text-xl">👩‍💼</div>
                    <div>
                        <div class="font-semibold">Employé</div>
                        <div class="text-xs text-slate-500">Déclarer des problèmes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Tailwind script run
        function initializeTailwind() {
            tailwind.config = {
                content: [],
                theme: {
                    extend: {}
                }
            }
        }
        let tickets = [];

        async function loadTickets() {
            try {
            const response = await fetch('get_tickets.php');
            tickets = await response.json();

            renderRecentTickets();
            renderTicketsTable();

            } catch (error) {
                console.error('Error loading tickets:', error);
            }
        }
        
        // Sample tickets
        // let tickets = [
        //     {
        //         id: "TKT-3921",
        //         title: "Écran noir sur PC-2381",
        //         type: "Matériel",
        //         assignee: "Youssef Alaoui",
        //         date: "12 Avr",
        //         status: "En cours",
        //         statusColor: "amber"
        //     },
        //     {
        //         id: "TKT-3920",
        //         title: "Impossible d'imprimer",
        //         type: "Matériel",
        //         assignee: "Non assigné",
        //         date: "11 Avr",
        //         status: "En attente",
        //         statusColor: "slate"
        //     },
        //     {
        //         id: "TKT-3919",
        //         title: "Logiciel de compta planté",
        //         type: "Logiciel",
        //         assignee: "Fatima Zahra",
        //         date: "11 Avr",
        //         status: "Résolu",
        //         statusColor: "emerald"
        //     }
        // ]
        
        // Sample users
        let users = [
            {
                name: "Youssef Alaoui",
                role: "Technicien",
                email: "youssef@srm.ma",
                lastLogin: "Aujourd'hui"
            },
            {
                name: "Fatima Zahra",
                role: "Employé",
                email: "fatima@srm.ma",
                lastLogin: "Hier"
            },
            {
                name: "Karim Bensaid",
                role: "Administrateur",
                email: "karim@srm.ma",
                lastLogin: "10 Avr"
            }
        ]
        
        // Sample inventory
        let inventoryItems = [
            {
                id: "PC-2381",
                name: "Dell OptiPlex 7090",
                status: "En service",
                location: "Étage 3 - Bureau 12"
            },
            {
                id: "IMP-114",
                name: "HP LaserJet Pro",
                status: "Hors service",
                location: "Salle de conférence A"
            },
            {
                id: "LAP-442",
                name: "Lenovo ThinkPad X1",
                status: "En service",
                location: "Direction"
            }
        ]
        
        let currentRole = 0 // 0 admin, 1 tech, 2 employee
        let currentPage = 'dashboard'
        
        let statusChartInstance = null
        
        const roleNames = ["Administrateur", "Technicien", "Employé"]
        const roleColors = ["blue", "orange", "purple"]
        
        function populateSidebar() {
            const menuContainer = document.getElementById("sidebar-menu")
            menuContainer.innerHTML = `
                <a onclick="navigateTo('dashboard');return false" class="nav-link nav-active flex items-center gap-x-3 px-6 py-[17px] text-slate-600 rounded-3xl mx-2 text-sm" id="menu-dashboard">
                    <i class="fa-solid fa-house w-4"></i>
                    <span>Tableau de bord</span>
                </a>
                
                <a onclick="navigateTo('tickets');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-tickets">
                    <i class="fa-solid fa-ticket w-4"></i>
                    <span>Réclamations</span>
                </a>
                
                <a onclick="navigateTo('new-ticket');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-new-ticket">
                    <i class="fa-solid fa-circle-plus w-4"></i>
                    <span>Nouvelle réclamation</span>
                </a>
                
                <a onclick="navigateTo('inventory');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-inventory">
                    <i class="fa-solid fa-hard-drive w-4"></i>
                    <span>Inventaire matériel</span>
                </a>
                
                <div class="h-px bg-slate-100 mx-6 my-5"></div>
                
                <div class="px-6 text-xs font-medium tracking-widest text-slate-400 mb-2 mt-6">GESTION</div>
                
                <a onclick="navigateTo('users');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-users">
                    <i class="fa-solid fa-users w-4"></i>
                    <span>Utilisateurs</span>
                </a>
                
                <a onclick="navigateTo('interventions');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-interventions">
                    <i class="fa-solid fa-wrench w-4"></i>
                    <span>Interventions</span>
                </a>
                
                <a onclick="navigateTo('reports');return false" class="nav-link flex items-center gap-x-3 px-6 py-[17px] text-slate-500 hover:text-slate-700 rounded-3xl mx-2 text-sm" id="menu-reports">
                    <i class="fa-solid fa-chart-column w-4"></i>
                    <span>Rapports</span>
                </a>
            `
        }
        
        function renderRecentTickets() {
            const container = document.getElementById("recent-tickets")
            container.innerHTML = ''
            
            tickets.slice(0, 3).forEach(ticket => {
                const div = document.createElement("div")
                div.className = "flex justify-between items-center px-2 py-3 border border-transparent hover:border-slate-200 rounded-3xl cursor-pointer"
                div.innerHTML = `
                    <div class="flex items-center gap-x-4">
                        <div class="text-xs font-mono text-slate-300">${ticket.id}</div>
                        <div>
                            <div class="text-xs text-slate-500">${ticket.type}</div>
                            <div class="line-clamp-1 text-sm font-medium">${ticket.title}</div>
                        </div>
                    </div>
                    <div class="text-[10px] px-4 py-1 bg-${ticket.statusColor}-100 text-${ticket.statusColor}-700 rounded-3xl">${ticket.status}</div>
                `
                container.append(div)
            })
        }
        
        function renderTicketsTable(filteredTickets) {
            const tbody = document.getElementById("tickets-table-body")
            tbody.innerHTML = ""
            
            const data = filteredTickets || tickets
            
            data.forEach((ticket, index) => {
                const tr = document.createElement("tr")
                tr.className = "table-row"
                tr.innerHTML = `
                    <td class="px-8 py-6 font-mono text-xs text-slate-400">${ticket.id}</td>
                    <td class="px-8 py-6">
                        <div class="max-w-[210px] truncate">${ticket.title}</div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="inline-flex px-4 py-1 text-xs rounded-3xl bg-slate-100">${ticket.type}</span>
                    </td>
                    <td class="px-8 py-6 text-sm">${ticket.assignee}</td>
                    <td class="px-8 py-6 text-xs text-slate-400">${ticket.date}</td>
                    <td class="px-8 py-6">
                        <span onclick="changeTicketStatus(this)" class="inline-flex items-center gap-x-2 text-xs font-medium px-5 py-2 rounded-3xl bg-${ticket.statusColor}-100 text-${ticket.statusColor}-700 cursor-pointer">
                            <span class="relative flex h-2 w-2">
                                <span class="status-dot animate-ping absolute inline-flex h-full w-full rounded-full bg-${ticket.statusColor}-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-${ticket.statusColor}-500"></span>
                            </span>
                            ${ticket.status}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <i onclick="deleteTicket(${index}); event.stopImmediatePropagation()" class="fa-solid fa-trash text-slate-300 hover:text-red-400 cursor-pointer"></i>
                    </td>
                `
                tbody.appendChild(tr)
            })
        }
        
        function renderUsersTable() {
            const tbody = document.getElementById("users-table")
            tbody.innerHTML = ""
            
            users.forEach((user, i) => {
                const tr = document.createElement("tr")
                tr.className = "border-b last:border-none"
                tr.innerHTML = `
                    <td class="pl-10 py-6 font-medium">${user.name}</td>
                    <td class="py-6">
                        <span class="inline-block px-5 text-xs py-2 rounded-3xl bg-${roleColors[i % 3]}-100 text-${roleColors[i % 3]}-700">${user.role}</span>
                    </td>
                    <td class="py-6 text-slate-500">${user.email}</td>
                    <td class="py-6 text-xs text-slate-400">${user.lastLogin}</td>
                    <td class="py-6 text-right pr-8">
                        <button onclick="editUser(${i}); event.stopImmediatePropagation()" 
                                class="text-xs px-7 py-3.5 border border-slate-300 rounded-3xl hover:border-blue-400">Modifier</button>
                    </td>
                `
                tbody.append(tr)
            })
        }
        
        function renderInventory() {
            const container = document.getElementById("inventory-grid")
            container.innerHTML = ""
            
            inventoryItems.forEach(item => {
                const isDown = item.status === "Hors service"
                
                const cardHTML = `
                <div class="border border-slate-100 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div class="font-mono text-xs bg-slate-100 px-4 py-2 rounded-3xl">${item.id}</div>
                        ${isDown ? `<span class="text-red-400 text-xs flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> HS</span>` : ''}
                    </div>
                    <div class="mt-8 text-xl font-medium">${item.name}</div>
                    <div class="text-xs text-slate-400 mt-1">${item.location}</div>
                    
                    <div class="flex items-center justify-between mt-12">
                        <div onclick="toggleHardwareStatus(this)" class="cursor-pointer text-xs font-medium flex items-center gap-x-2 ${isDown ? 'text-red-400' : 'text-emerald-500'}">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full ${isDown ? 'bg-red-400' : 'bg-emerald-400'} opacity-40"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 ${isDown ? 'bg-red-500' : 'bg-emerald-500'}"></span>
                            </span>
                            <span>${item.status}</span>
                        </div>
                        
                        <button onclick="viewHardwareDetail(event)" class="text-xs px-6 py-3 border border-slate-200 hover:bg-slate-50 rounded-3xl">Détails</button>
                    </div>
                </div>`
                
                container.innerHTML += cardHTML
            })
        }
        
        function renderInterventionList() {
            const container = document.getElementById("intervention-list")
            container.innerHTML = `
                <div class="px-8 py-7 flex justify-between items-center border-b hover:bg-slate-50 cursor-pointer">
                    <div class="flex items-center gap-x-5">
                        <div class="font-mono text-xs bg-orange-100 text-orange-400 px-4 py-2.5 rounded-3xl">INT-44</div>
                        <div>
                            <div class="font-medium">Mise à jour antivirus - PC direction</div>
                            <div class="text-xs text-slate-400">Youssef Alaoui • 14:00</div>
                        </div>
                    </div>
                    <div class="text-xs px-6 py-2 bg-orange-100 text-orange-500 font-medium rounded-3xl">En cours</div>
                </div>
                
                <div class="px-8 py-7 flex justify-between items-center border-b hover:bg-slate-50 cursor-pointer">
                    <div class="flex items-center gap-x-5">
                        <div class="font-mono text-xs bg-slate-100 text-slate-400 px-4 py-2.5 rounded-3xl">INT-43</div>
                        <div>
                            <div class="font-medium">Remplacement disque dur - Salle formation</div>
                            <div class="text-xs text-slate-400">Prévu le 15 avr</div>
                        </div>
                    </div>
                    <div class="text-xs px-6 py-2 bg-slate-200 text-slate-600 font-medium rounded-3xl">Planifié</div>
                </div>
            `
        }
        
        
        
        function createStatusChart() {
            const ctx = document.getElementById('statusChart')
            
            if (statusChartInstance) statusChartInstance.destroy()
            
            statusChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['En attente', 'En cours', 'Résolu', 'Fermé'],
                    datasets: [{
                        data: [23, 37, 62, 20],
                        backgroundColor: [
                            '#64748b',
                            '#f59e0b',
                            '#10b981',
                            '#3b82f6'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 5,
                        hoverOffset: 20
                    }]
                },
                options: {
                    cutout: "72%",
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 8,
                                padding: 25,
                                usePointStyle: true,
                                font: {
                                    size: 13
                                }
                            }
                        }
                    }
                }
            })
        }
        
        function createReportCharts() {
            // Report chart 1
            const ctx1 = document.getElementById("reportChart1")
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr'],
                    datasets: [{
                        label: 'Tickets ouverts',
                        data: [45, 62, 38, 81],
                        backgroundColor: '#1e40af'
                    }, {
                        label: 'Tickets résolus',
                        data: [33, 59, 51, 67],
                        backgroundColor: '#10b981'
                    }]
                },
                options: {
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            })
            
            // Report chart 2 - pie
            const ctx2 = document.getElementById("reportChart2")
            new Chart(ctx2, {
                type: 'pie',
                data: {
                    labels: ['RH', 'Finance', 'Technique', 'Marketing'],
                    datasets: [{
                        data: [12, 27, 41, 20],
                        backgroundColor: ['#64748b', '#eab308', '#22c55e', '#a855f7']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: "right"
                        }
                    }
                }
            })
        }
        
        function selectType(el) {
            document.querySelectorAll('.type-option').forEach(option => {
                option.classList.remove('border-blue-500', 'bg-white')
                option.classList.add('border-transparent', 'bg-slate-50')
            })
            el.classList.add('border-blue-500', 'bg-white')
        }
        
        function setPriority(el) {
            const parent = el.parentElement
            Array.from(parent.children).forEach(child => {
                child.classList.remove('!bg-amber-100', '!text-amber-500')
                if (child.textContent === "Élevée") child.classList.add('!bg-red-50', '!text-red-400')
            })
            
            el.classList.add('!bg-amber-100', '!text-amber-500')
        }
        
        function submitTicket(e) {
            e.preventDefault()
            
            const description = document.getElementById("ticket-desc").value.trim()
            
            if (!description) {
                alert("Veuillez décrire le problème.")
                return
            }
            
            // Add to tickets
            tickets.unshift({
                id: "TKT-" + (3900 + tickets.length + 1),
                title: description.substring(0, 32) + "...",
                type: "Logiciel",
                assignee: "Non assigné",
                date: "Aujourd'hui",
                status: "En attente",
                statusColor: "slate"
            })
            
            alert("✅ Réclamation envoyée avec succès !\n\nID généré : TKT-" + (3900 + tickets.length))
            
            // Reset form
            document.getElementById("ticket-desc").value = ""
            
            // Switch back to dashboard
            setTimeout(() => {
                navigateTo('dashboard')
                renderRecentTickets()
                renderTicketsTable()
            }, 1200)
        }
        
        function filterTickets(el) {
            document.querySelectorAll('#page-tickets .flex.border > div').forEach(div => {
                div.classList.remove('active-filter', 'bg-blue-600', 'text-white')
                if (div === el) {
                    div.classList.add('active-filter')
                }
            })
            
            // For demo, just re-render
            renderTicketsTable()
        }
        
        function changeTicketStatus(el) {
            const statuses = ["En attente", "En cours", "Résolu", "Fermé"]
            let current = el.textContent.trim()
            
            let idx = statuses.indexOf(current)
            idx = (idx + 1) % statuses.length
            
            let newStatus = statuses[idx]
            let color = "slate"
            
            if (newStatus === "En cours") color = "amber"
            else if (newStatus === "Résolu") color = "emerald"
            else if (newStatus === "Fermé") color = "blue"
            
            el.innerHTML = `
                <span class="relative flex h-2 w-2">
                    <span class="status-dot animate-ping absolute inline-flex h-full w-full rounded-full bg-${color}-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-${color}-500"></span>
                </span>
                ${newStatus}
            `
            el.className = `inline-flex items-center gap-x-2 text-xs font-medium px-5 py-2 rounded-3xl bg-${color}-100 text-${color}-700 cursor-pointer`
        }
        
        function deleteTicket(index) {
            if (confirm("Supprimer cette réclamation ?")) {
                tickets.splice(index, 1)
                renderTicketsTable()
            }
        }
        
        function toggleHardwareStatus(el) {
            if (el.textContent.includes("Hors service")) {
                el.innerHTML = `
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-40"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span>En service</span>
                `
                el.className = "cursor-pointer text-xs font-medium flex items-center gap-x-2 text-emerald-500"
            } else {
                el.innerHTML = `
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-40"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    <span>Hors service</span>
                `
                el.className = "cursor-pointer text-xs font-medium flex items-center gap-x-2 text-red-400"
            }
        }
        
        function viewHardwareDetail(e) {
            e.stopImmediatePropagation()
            alert("Détails du matériel ouvert dans une fenêtre modale (démo).")
        }
        
        function filterInventory() {
            const term = document.getElementById("inventory-search").value.toLowerCase()
            const filtered = inventoryItems.filter(item => 
                item.name.toLowerCase().includes(term) || 
                item.id.toLowerCase().includes(term)
            )
            
            const container = document.getElementById("inventory-grid")
            container.innerHTML = ""
            
            if (filtered.length === 0) {
                container.innerHTML = `<div class="col-span-3 text-slate-300 py-12 text-center">Aucun résultat</div>`
                return
            }
            
            filtered.forEach(item => {
                const isDown = item.status === "Hors service"
                const cardHTML = `
                <div class="border border-slate-100 rounded-3xl p-6 card-hover">
                    <div class="flex justify-between">
                        <div class="font-mono text-xs bg-slate-100 px-4 py-2 rounded-3xl">${item.id}</div>
                        ${isDown ? `<span class="text-red-400 text-xs flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> HS</span>` : ''}
                    </div>
                    <div class="mt-8 text-xl font-medium">${item.name}</div>
                    <div class="text-xs text-slate-400 mt-1">${item.location}</div>
                    
                    <div class="flex items-center justify-between mt-12">
                        <div onclick="toggleHardwareStatus(this)" class="cursor-pointer text-xs font-medium flex items-center gap-x-2 ${isDown ? 'text-red-400' : 'text-emerald-500'}">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full ${isDown ? 'bg-red-400' : 'bg-emerald-400'} opacity-40"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 ${isDown ? 'bg-red-500' : 'bg-emerald-500'}"></span>
                            </span>
                            <span>${item.status}</span>
                        </div>
                        
                        <button onclick="viewHardwareDetail(event)" class="text-xs px-6 py-3 border border-slate-200 hover:bg-slate-50 rounded-3xl">Détails</button>
                    </div>
                </div>`
                container.innerHTML += cardHTML
            })
        }
        
        function markDone(el) {
            el.classList.toggle('text-teal-500')
            el.classList.toggle('text-slate-200')
            
            if (Math.random() > 0.6) {
                setTimeout(() => {
                    alert("Intervention terminée ! 🎉")
                }, 400)
            }
        }
        
        function navigateTo(page) {
            // Hide all pages
            document.querySelectorAll('#main-content > div').forEach(div => {
                div.classList.add('hidden')
            })
            
            // Show requested
            const pageEl = document.getElementById('page-' + page)
            if (pageEl) {
                pageEl.classList.remove('hidden')
            } else if (page === 'dashboard') {
                document.getElementById('page-dashboard').classList.remove('hidden')
            }
            
            currentPage = page
            
            // Update active menu
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('nav-active')
                if (link.id === 'menu-' + page) {
                    link.classList.add('nav-active')
                }
            })
            
            // Special case for new-ticket
            if (page === 'new-ticket') {
                document.getElementById('page-new-ticket').classList.remove('hidden')
            }
            
            // Refresh charts if needed
            if (page === 'reports' && !document.getElementById('reportChart1').hasAttribute('data-drawn')) {
                document.getElementById('reportChart1').setAttribute('data-drawn', 'true')
                createReportCharts()
            }
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar")
            if (sidebar.style.width === "72px") {
                sidebar.style.width = "288px"
            } else {
                sidebar.style.width = "72px"
            }
        }
        
        function toggleNotifications() {
            const drawer = document.getElementById("notif-drawer")
            drawer.classList.toggle("hidden")
            drawer.classList.toggle("flex")
        }
        
        function showProfileModal() {
            document.getElementById("profile-modal").classList.remove("hidden")
            document.getElementById("profile-modal").classList.add("flex")
        }
        
        function hideProfileModal() {
            const modal = document.getElementById("profile-modal")
            modal.classList.add("hidden")
            modal.classList.remove("flex")
        }
        
        function showRoleModal() {
            document.getElementById("role-modal").classList.remove("hidden")
            document.getElementById("role-modal").classList.add("flex")
        }
        
        function hideRoleModal() {
            const modal = document.getElementById("role-modal")
            modal.classList.add("hidden")
            modal.classList.remove("flex")
        }
        
        function switchRole() {
            currentRole = (currentRole + 1) % 3
            updateUIForRole()
        }
        
        function switchToRole(n) {
            currentRole = n
            updateUIForRole()
        }
        
        function updateUIForRole() {
            const roleEl = document.getElementById("user-role")
            const nameEl = document.getElementById("user-name")
            const avatar = document.getElementById("user-avatar")
            const topBadge = document.getElementById("top-role-badge")
            const topName = document.getElementById("top-user-name")
            
            if (currentRole === 0) {
                // Admin
                roleEl.textContent = "Administrateur"
                roleEl.className = "text-blue-600 text-xs font-medium"
                nameEl.textContent = "Ahmed Diop"
                avatar.innerHTML = "AD"
                avatar.className = "w-9 h-9 bg-blue-100 text-blue-700 rounded-2xl flex items-center justify-center font-semibold text-lg shadow-inner"
                topBadge.textContent = "ADMIN"
                topBadge.className = "px-3 py-0.5 bg-blue-100 text-blue-700 rounded-3xl text-[10px] font-bold"
            } 
            else if (currentRole === 1) {
                // Technician
                roleEl.textContent = "Technicien IT"
                roleEl.className = "text-orange-500 text-xs font-medium"
                nameEl.textContent = "Youssef Alaoui"
                avatar.innerHTML = "YA"
                avatar.className = "w-9 h-9 bg-orange-100 text-orange-700 rounded-2xl flex items-center justify-center font-semibold text-lg shadow-inner"
                topBadge.textContent = "TECH"
                topBadge.className = "px-3 py-0.5 bg-orange-100 text-orange-700 rounded-3xl text-[10px] font-bold"
                
                // Show technician dashboard by default
                navigateTo('tech-dashboard')
            } 
            else if (currentRole === 2) {
                // Employee
                roleEl.textContent = "Employée"
                roleEl.className = "text-purple-600 text-xs font-medium"
                nameEl.textContent = "Fatima Berrada"
                avatar.innerHTML = "FB"
                avatar.className = "w-9 h-9 bg-purple-100 text-purple-700 rounded-2xl flex items-center justify-center font-semibold text-lg shadow-inner"
                topBadge.textContent = "EMP"
                topBadge.className = "px-3 py-0.5 bg-purple-100 text-purple-700 rounded-3xl text-[10px] font-bold"
                
                navigateTo('employee-dashboard')
            }
            
            // Update sidebar title
            const title = document.querySelector(".logo-font")
            if (title) title.style.opacity = 1
        }
        
        function showAddUserModal() {
            document.getElementById("add-user-modal").classList.remove("hidden")
            document.getElementById("add-user-modal").classList.add("flex")
        }
        
        function hideAddUserModal() {
            const modal = document.getElementById("add-user-modal")
            modal.classList.add("hidden")
            modal.classList.remove("flex")
        }
        
        function addNewUser() {
            const name = document.getElementById("modal-name").value || "Nouvel Utilisateur"
            const role = document.getElementById("modal-role").value
            const email = document.getElementById("modal-email").value || "new@srm.ma"
            
            users.unshift({
                name: name,
                role: role,
                email: email,
                lastLogin: "Maintenant"
            })
            
            hideAddUserModal()
            renderUsersTable()
            
            // Toast
            showToast("Utilisateur ajouté avec succès")
        }
        
        function editUser(index) {
            const user = users[index]
            const newName = prompt("Modifier le nom :", user.name)
            if (newName) {
                user.name = newName
                renderUsersTable()
            }
        }
        
        function handleSearch() {
            const query = document.getElementById("global-search").value
            if (query.trim() === "") return
            alert("Résultats de recherche pour : " + query + "\n\n(La recherche est simulée)")
            document.getElementById("global-search").value = ""
            navigateTo("tickets")
        }
        
        function exportReport() {
            showToast("Rapport PDF généré et téléchargé")
        }
        
        function fakeExport() {
            showToast("Fichier exporté avec succès")
        }
        
        function newTicket() {
            navigateTo("new-ticket")
        }
        
        function logout() {
            if (confirm("Voulez-vous vraiment vous déconnecter ?")) {
                window.location.reload()
            }
        }
        
        function showToast(message) {
            const toast = document.createElement("div")
            toast.style.position = "fixed"
            toast.style.bottom = "20px"
            toast.style.right = "20px"
            toast.style.backgroundColor = "#0f172a"
            toast.style.color = "#f1f5f9"
            toast.style.padding = "16px 24px"
            toast.style.borderRadius = "9999px"
            toast.style.boxShadow = "0 25px 50px -12px rgb(15 23 42)"
            toast.style.display = "flex"
            toast.style.alignItems = "center"
            toast.style.gap = "12px"
            toast.style.zIndex = "99999"
            toast.style.opacity = "0"
            toast.style.transition = "all 0.3s cubic-bezier(0.4, 0, 0.2, 1)"
            toast.innerHTML = `
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span class="text-sm font-medium">${message}</span>
            `
            document.body.appendChild(toast)
            
            // Trigger animation
            setTimeout(() => {
                toast.style.opacity = "1"
                toast.style.transform = "translateY(0)"
            }, 10)
            
            setTimeout(() => {
                toast.style.opacity = "0"
                toast.style.transform = "translateY(15px)"
                setTimeout(() => toast.remove(), 300)
            }, 2800)
        }
        
        function simulateLogin() {
            // Demo only
            console.log('%cSRM-RSK Dashboard prêt !', 'font-family:monospace;color:#1e40af;font-size:10px')
        }
        
        // Keyboard shortcuts
        function handleKeys(e) {
            if (e.metaKey && e.key === "k") {
                e.preventDefault()
                const search = document.getElementById("global-search")
                search.focus()
            }
        }
        
        // Initialize everything
        async function initializeApp() {
            initializeTailwind()
            populateSidebar()
            renderRecentTickets()
            renderTicketsTable()
            renderUsersTable()
            renderInventory()
            renderInterventionList()
            
            createStatusChart()
            await loadTickets() 
            
            // Default page
            navigateTo('dashboard')
            
            // Make the first nav active
            const firstNav = document.getElementById("menu-dashboard")
            if (firstNav) firstNav.classList.add("nav-active")
            
            // Keyboard
            document.addEventListener("keydown", handleKeys)
            
            // Make search input nicer
            const searchInput = document.getElementById("global-search")
            searchInput.addEventListener("focus", function() {
                this.parentElement.style.boxShadow = "0 0 0 4px rgb(147 197 253)"
            })
            searchInput.addEventListener("blur", function() {
                this.parentElement.style.boxShadow = "none"
            })
            
            // Demo notification count animation
            let count = 3
            setInterval(() => {
                count = count === 3 ? 4 : 3
                const badge = document.getElementById("notif-count")
                badge.textContent = count
            }, 4000)
            
            // Show a welcome toast
            setTimeout(() => {
                showToast("Connecté en tant qu'administrateur")
            }, 2100)
            
            // Make the page fully interactive
            console.log('%c✅ Application SRM-RSK complètement fonctionnelle chargée.', 'color:#16a34a; font-size:13px')
            
            // Simulate data refresh
            setTimeout(() => {
                const statTotal = document.getElementById("stat-total")
                if (statTotal) statTotal.textContent = "158"
            }, 4500)
            
            // Make sure all buttons look active
            updateUIForRole()
        }
        
        // Boot app
        window.onload = initializeApp
    </script>
</body>
</html>
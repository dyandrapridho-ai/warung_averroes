<?php include ("active_sidebar.php");?>

 <aside class="hidden md:flex flex-col p-4 space-y-2 h-screen w-64 border-r border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
                <div class="flex items-center space-x-3 px-2 mb-8">
                        <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-lg">
                                <span class="material-symbols-outlined" data-icon="storefront">storefront</span>
                        </div>
                        <div>
                                <h1 class="text-lg font-black text-slate-900 dark:text-white leading-tight">Warung Averroes</h1>
                                <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Admin Terminal</p>
                        </div>
                </div>
                <nav class="flex-1 space-y-1">
                        <a class="flex items-center space-x-3 px-3 py-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 transition-transform active:scale-95 font-medium text-sm" href="#">
                                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                                <span>Dashboard</span>
                        </a>
                        <a class="flex items-center space-x-3 px-3 py-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 transition-transform active:scale-95 font-medium text-sm" href="#">
                                <span class="material-symbols-outlined" data-icon="point_of_sale">point_of_sale</span>
                                <span>POS</span>
                        </a>
                        <a class="flex items-center space-x-3 px-3 py-2.5 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300 rounded-lg transition-transform active:scale-95 font-medium text-sm" href="#">
                                <span class="material-symbols-outlined" data-icon="inventory_2" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                                <span>Inventory</span>
                        </a>
                        <a class="flex items-center space-x-3 px-3 py-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 transition-transform active:scale-95 font-medium text-sm" href="#">
                                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                                <span>Reports</span>
                        </a>
                        <a class="flex items-center space-x-3 px-3 py-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 transition-transform active:scale-95 font-medium text-sm" href="#">
                                <span class="material-symbols-outlined" data-icon="badge">badge</span>
                                <span>Staff</span>
                        </a>
                </nav>
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-1">
                        <button class="w-full text-left flex items-center space-x-3 px-3 py-2.5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 transition-transform active:scale-95 font-medium text-sm">
                                <span class="material-symbols-outlined" data-icon="help">help</span>
                                <span>Support</span>
                        </button>
                        <button class="w-full text-left flex items-center space-x-3 px-3 py-2.5 text-error hover:bg-red-50 dark:hover:bg-red-900/10 transition-transform active:scale-95 font-medium text-sm">
                                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                                <span>Logout</span>
                        </button>
                </div>
        </aside>
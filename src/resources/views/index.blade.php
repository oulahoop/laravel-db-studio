<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel DB Studio</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons (Heroicons via CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        [v-cloak] { display: none; }

        .table-row:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div id="app" v-cloak>
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-full mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <i class="fas fa-database text-blue-600 text-2xl"></i>
                        <h1 class="text-2xl font-bold text-gray-900">Laravel DB Studio</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button
                            @click="showQueryEditor = !showQueryEditor"
                            class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-terminal"></i>
                            <span>SQL Query</span>
                        </button>
                        <button
                            @click="refreshTables"
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex h-[calc(100vh-73px)]">
            <!-- Sidebar - Tables List -->
            <aside class="w-64 bg-white border-r border-gray-200 overflow-y-auto scrollbar-thin">
                <div class="p-4">
                    <div class="mb-4">
                        <input
                            v-model="tableSearch"
                            type="text"
                            placeholder="Rechercher une table..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div v-if="loading" class="text-center py-8">
                        <i class="fas fa-spinner fa-spin text-blue-600 text-2xl"></i>
                    </div>

                    <div v-else class="space-y-1">
                        <button
                            v-for="table in filteredTables"
                            :key="table.name"
                            @click="selectTable(table.name)"
                            :class="[
                                'w-full text-left px-3 py-3 rounded-lg transition flex items-center justify-between group',
                                selectedTable === table.name
                                    ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-600'
                                    : 'hover:bg-gray-50 text-gray-700'
                            ]">
                            <div class="flex items-center space-x-2 overflow-hidden">
                                <i class="fas fa-table text-sm"></i>
                                <span class="font-medium truncate">@{{ table.name }}</span>
                            </div>
                            <div class="flex flex-col items-end text-xs">
                                <span class="text-gray-500">@{{ table.row_count }} rows</span>
                                <span class="text-gray-400">@{{ table.columns }} cols</span>
                            </div>
                        </button>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 overflow-hidden flex flex-col">
                <!-- SQL Query Editor Modal -->
                <div v-if="showQueryEditor" class="absolute inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[80vh] overflow-hidden">
                        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold">Éditeur SQL</h3>
                            <button @click="showQueryEditor = false" class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="p-4">
                            <textarea
                                v-model="sqlQuery"
                                class="w-full h-32 px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm focus:ring-2 focus:ring-blue-500"
                                placeholder="SELECT * FROM users WHERE ..."></textarea>
                            <button
                                @click="executeQuery"
                                :disabled="queryLoading"
                                class="mt-3 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition disabled:opacity-50">
                                <i :class="queryLoading ? 'fas fa-spinner fa-spin' : 'fas fa-play'"></i>
                                Exécuter
                            </button>
                        </div>
                        <div v-if="queryResults" class="p-4 border-t border-gray-200 max-h-96 overflow-auto scrollbar-thin">
                            <pre class="bg-gray-50 p-3 rounded text-sm">@{{ JSON.stringify(queryResults, null, 2) }}</pre>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div v-if="!selectedTable" class="flex-1 flex items-center justify-center text-gray-400">
                    <div class="text-center">
                        <i class="fas fa-database text-6xl mb-4"></i>
                        <p class="text-xl">Sélectionnez une table pour commencer</p>
                    </div>
                </div>

                <div v-else class="flex-1 flex flex-col overflow-hidden">
                    <!-- Table Header -->
                    <div class="bg-white border-b border-gray-200 p-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <h2 class="text-xl font-bold text-gray-900">@{{ selectedTable }}</h2>
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                    @{{ tableData.total || 0 }} lignes
                                </span>
                            </div>
                            <button
                                @click="openCreateModal"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-plus"></i> Nouvelle ligne
                            </button>
                        </div>

                        <!-- Search Bar -->
                        <div class="flex space-x-3">
                            <input
                                v-model="searchQuery"
                                @input="debouncedSearch"
                                type="text"
                                placeholder="Rechercher dans la table..."
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <button
                                @click="loadTableData"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Table Data -->
                    <div class="flex-1 overflow-auto scrollbar-thin bg-white">
                        <div v-if="dataLoading" class="flex items-center justify-center h-full">
                            <i class="fas fa-spinner fa-spin text-blue-600 text-3xl"></i>
                        </div>

                        <table v-else class="w-full">
                            <thead class="bg-gray-50 sticky top-0 z-10">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Actions
                                    </th>
                                    <th
                                        v-for="column in tableStructure.columns"
                                        :key="column.name"
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b cursor-pointer hover:bg-gray-100"
                                        @click="sortBy(column.name)">
                                        <div class="flex items-center space-x-1">
                                            <span>@{{ column.name }}</span>
                                            <i v-if="column.auto_increment" class="fas fa-key text-yellow-500 text-xs"></i>
                                            <i v-if="!column.nullable" class="fas fa-asterisk text-red-500 text-[8px]"></i>
                                        </div>
                                        <div class="text-[10px] text-gray-400 normal-case">@{{ column.type }}</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr
                                    v-for="(row, index) in tableData.data"
                                    :key="index"
                                    class="table-row">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex space-x-2">
                                            <button
                                                @click="openEditModal(row)"
                                                class="text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button
                                                @click="deleteRow(row)"
                                                class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td
                                        v-for="column in tableStructure.columns"
                                        :key="column.name"
                                        class="px-4 py-3 text-sm text-gray-900">
                                        <div class="max-w-xs truncate" :title="row[column.name]">
                                            @{{ formatValue(row[column.name]) }}
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="bg-white border-t border-gray-200 px-4 py-3 flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Affichage de <span class="font-medium">@{{ ((tableData.current_page - 1) * tableData.per_page) + 1 }}</span>
                            à <span class="font-medium">@{{ Math.min(tableData.current_page * tableData.per_page, tableData.total) }}</span>
                            sur <span class="font-medium">@{{ tableData.total }}</span> résultats
                        </div>
                        <div class="flex space-x-2">
                            <button
                                @click="previousPage"
                                :disabled="tableData.current_page <= 1"
                                class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <span class="px-3 py-1">Page @{{ tableData.current_page }} / @{{ tableData.last_page }}</span>
                            <button
                                @click="nextPage"
                                :disabled="tableData.current_page >= tableData.last_page"
                                class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Edit/Create Modal -->
                <div v-if="showEditModal" class="absolute inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[80vh] overflow-hidden">
                        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold">@{{ editingRow ? 'Modifier' : 'Créer' }} une ligne</h3>
                            <button @click="showEditModal = false" class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="p-4 overflow-y-auto max-h-96 scrollbar-thin">
                            <div class="space-y-4">
                                <div
                                    v-for="column in tableStructure.columns"
                                    :key="column.name"
                                    v-show="!column.auto_increment || editingRow"
                                    class="flex flex-col">
                                    <label class="text-sm font-medium text-gray-700 mb-1">
                                        @{{ column.name }}
                                        <span v-if="!column.nullable && !column.auto_increment" class="text-red-500">*</span>
                                        <span class="text-xs text-gray-500 ml-2">(@{{ column.type }})</span>
                                    </label>
                                    <input
                                        v-model="formData[column.name]"
                                        :disabled="column.auto_increment && !editingRow"
                                        :type="getInputType(column.type)"
                                        class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100">
                                </div>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-200 flex justify-end space-x-3">
                            <button
                                @click="showEditModal = false"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                Annuler
                            </button>
                            <button
                                @click="saveRow"
                                :disabled="saveLoading"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
                                <i :class="saveLoading ? 'fas fa-spinner fa-spin' : 'fas fa-save'"></i>
                                Enregistrer
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Vue 3 -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    tables: [],
                    selectedTable: null,
                    tableStructure: { columns: [], indexes: [], foreign_keys: [] },
                    tableData: { data: [], total: 0, per_page: 50, current_page: 1, last_page: 1 },
                    loading: false,
                    dataLoading: false,
                    saveLoading: false,
                    queryLoading: false,
                    tableSearch: '',
                    searchQuery: '',
                    showEditModal: false,
                    showQueryEditor: false,
                    editingRow: null,
                    formData: {},
                    sqlQuery: '',
                    queryResults: null,
                    orderBy: null,
                    orderDirection: 'asc',
                    searchDebounce: null,
                }
            },
            computed: {
                filteredTables() {
                    if (!this.tableSearch) return this.tables;
                    return this.tables.filter(table =>
                        table.name.toLowerCase().includes(this.tableSearch.toLowerCase())
                    );
                }
            },
            methods: {
                async fetchTables() {
                    this.loading = true;
                    try {
                        const response = await fetch('/db-studio/api/tables');
                        const data = await response.json();
                        if (data.success) {
                            this.tables = data.data;
                        }
                    } catch (error) {
                        console.error('Error fetching tables:', error);
                        alert('Erreur lors du chargement des tables');
                    } finally {
                        this.loading = false;
                    }
                },
                async selectTable(tableName) {
                    this.selectedTable = tableName;
                    this.searchQuery = '';
                    this.orderBy = null;
                    await this.loadTableStructure();
                    await this.loadTableData();
                },
                async loadTableStructure() {
                    try {
                        const response = await fetch(`/db-studio/api/tables/${this.selectedTable}/structure`);
                        const data = await response.json();
                        if (data.success) {
                            this.tableStructure = data.data;
                        }
                    } catch (error) {
                        console.error('Error loading table structure:', error);
                    }
                },
                async loadTableData() {
                    this.dataLoading = true;
                    try {
                        const params = new URLSearchParams({
                            page: this.tableData.current_page,
                            per_page: this.tableData.per_page,
                        });

                        if (this.searchQuery) params.append('search', this.searchQuery);
                        if (this.orderBy) {
                            params.append('order_by', this.orderBy);
                            params.append('order_direction', this.orderDirection);
                        }

                        const response = await fetch(`/db-studio/api/tables/${this.selectedTable}/data?${params}`);
                        const data = await response.json();
                        if (data.success) {
                            this.tableData = data.data;
                        }
                    } catch (error) {
                        console.error('Error loading table data:', error);
                    } finally {
                        this.dataLoading = false;
                    }
                },
                openCreateModal() {
                    this.editingRow = null;
                    this.formData = {};
                    this.showEditModal = true;
                },
                openEditModal(row) {
                    this.editingRow = row;
                    this.formData = { ...row };
                    this.showEditModal = true;
                },
                async saveRow() {
                    this.saveLoading = true;
                    try {
                        const primaryKey = this.tableStructure.primary_key || 'id';
                        const url = this.editingRow
                            ? `/db-studio/api/tables/${this.selectedTable}/rows/${this.editingRow[primaryKey]}`
                            : `/db-studio/api/tables/${this.selectedTable}/rows`;

                        const method = this.editingRow ? 'PUT' : 'POST';

                        const response = await fetch(url, {
                            method,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify(this.formData),
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.showEditModal = false;
                            await this.loadTableData();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error saving row:', error);
                        alert('Erreur lors de la sauvegarde');
                    } finally {
                        this.saveLoading = false;
                    }
                },
                async deleteRow(row) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cette ligne ?')) return;

                    try {
                        const primaryKey = this.tableStructure.primary_key || 'id';
                        const response = await fetch(`/db-studio/api/tables/${this.selectedTable}/rows/${row[primaryKey]}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                        });

                        const data = await response.json();
                        if (data.success) {
                            await this.loadTableData();
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error deleting row:', error);
                        alert('Erreur lors de la suppression');
                    }
                },
                async executeQuery() {
                    this.queryLoading = true;
                    this.queryResults = null;
                    try {
                        const response = await fetch('/db-studio/api/query', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ sql: this.sqlQuery }),
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.queryResults = data.data;
                        } else {
                            alert('Erreur: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error executing query:', error);
                        alert('Erreur lors de l\'exécution de la requête');
                    } finally {
                        this.queryLoading = false;
                    }
                },
                sortBy(columnName) {
                    if (this.orderBy === columnName) {
                        this.orderDirection = this.orderDirection === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.orderBy = columnName;
                        this.orderDirection = 'asc';
                    }
                    this.loadTableData();
                },
                debouncedSearch() {
                    clearTimeout(this.searchDebounce);
                    this.searchDebounce = setTimeout(() => {
                        this.tableData.current_page = 1;
                        this.loadTableData();
                    }, 500);
                },
                previousPage() {
                    if (this.tableData.current_page > 1) {
                        this.tableData.current_page--;
                        this.loadTableData();
                    }
                },
                nextPage() {
                    if (this.tableData.current_page < this.tableData.last_page) {
                        this.tableData.current_page++;
                        this.loadTableData();
                    }
                },
                refreshTables() {
                    this.fetchTables();
                    if (this.selectedTable) {
                        this.loadTableData();
                    }
                },
                formatValue(value) {
                    if (value === null) return '(NULL)';
                    if (value === '') return '(vide)';
                    if (typeof value === 'boolean') return value ? 'true' : 'false';
                    return value;
                },
                getInputType(columnType) {
                    const type = columnType.toLowerCase();
                    if (type.includes('int')) return 'number';
                    if (type.includes('date') || type.includes('time')) return 'datetime-local';
                    if (type.includes('bool')) return 'checkbox';
                    return 'text';
                }
            },
            mounted() {
                this.fetchTables();
            }
        }).mount('#app');
    </script>
</body>
</html>


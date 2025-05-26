<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 leading-tight">
            Ledger Management
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter & Create Actions -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Filter Ledgers</h3>
                </div>

                <!-- Filters Form -->
                <form class="flex flex-wrap items-end gap-4" aria-label="Ledger Filters" action="{{ route('ledgers') }}" method="GET">
                    @csrf
                    <!-- Search Input -->
                    <div class="flex flex-col">
                        <label for="search" class="text-sm text-gray-700 dark:text-gray-300 mb-1">Search by Title or User</label>
                        <input id="search" type="text" placeholder="e.g. Sales Ledger, John Doe"
                            class="border-gray-300 dark:border-gray-600 rounded-lg text-sm py-2 px-3 focus:ring-2 focus:ring-blue-500 w-60" />
                    </div>

                    <!-- Status Filter -->
                    <div class="flex flex-col">
                        <label for="status" class="text-sm text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select id="status" name="status"
                            class="border-gray-300 dark:border-gray-600 rounded-lg text-sm py-2 px-3 focus:ring-2 focus:ring-blue-500 w-48">
                            {{-- <option value="all">All Status</option> --}}
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>

                    <!-- Date Range Filters -->
                    <div class="flex flex-col">
                        <label for="start-date" class="text-sm text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                        <input id="start-date" type="date" name="start_date"
                            class="border-gray-300 dark:border-gray-600 rounded-lg text-sm py-2 px-3 focus:ring-2 focus:ring-blue-500 w-48" />
                    </div>

                    <div class="flex flex-col">
                        <label for="end-date" class="text-sm text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                        <input id="end-date" type="date" name="end_date"
                            class="border-gray-300 dark:border-gray-600 rounded-lg text-sm py-2 px-3 focus:ring-2 focus:ring-blue-500 w-48" />
                    </div>

                    <!-- Apply Filters Button -->
                    <div class="flex flex-col">
                        <label class="text-sm text-transparent mb-1">.</label> <!-- Spacer -->
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 px-4 rounded-lg flex items-center gap-2 transition duration-200">
                            <i class="fas fa-filter"></i><span>Apply Filters</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Ledger Actions and Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-x-auto p-4">
                <!-- Action Buttons -->
                <div class="flex justify-end mb-4">
                    <a href="{{route('openledgerform')}}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 px-4 rounded-md flex items-center space-x-2 transition duration-200 me-2">
                        <i class="fas fa-plus-circle me-1"></i><span>Create New Ledger</span>
                    </a>
                    <a href="#" class="bg-green-600 hover:bg-green-700 text-white text-sm py-2 px-4 rounded-md flex items-center space-x-2 transition duration-200">
                        <i class="fas fa-file-export me-1"></i><span>Export Ledgers</span>
                    </a>
                </div>

                <!-- Ledgers Table -->
                <table class="min-w-full text-sm text-gray-700 dark:text-gray-300">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-left text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-3">Ledger Title</th>
                            <th class="px-6 py-3">Date Generated</th>
                            <th class="px-6 py-3">Created By</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($ledgers as $ledger)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                                <td class="px-6 py-4">{{ $ledger->party_name }}</td>
                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($ledger->transaction_date)->format('Y-m-d') }}</td>
                                <td class="px-6 py-4">{{ $ledger->created_by ?? 'Admin' }}</td> <!-- Add created_by column if exists -->
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
                                        {{ $ledger->account_type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 flex space-x-3">
                                    <a href="javascript:void(0)" onclick="openLedgerViewModal({{ $ledger->id }})" class="hover:text-blue-600 flex items-center space-x-1" title="View Ledger">
                                        <i class="fas fa-eye"></i><span>View</span>
                                    </a>
                                    <a href="{{ route('download.ledger.pdf', $ledger->id) }}" class="hover:text-gray-600 flex items-center space-x-1" title="Print Ledger">
                                        <i class="fas fa-print"></i><span>Print</span>
                                    </a>
                                    <a href="javascript:void(0)" onclick="openLedgerEmailModal({{ $ledger->id }})" class="hover:text-indigo-600 flex items-center space-x-1" title="Email Ledger">
                                        <i class="fas fa-envelope"></i><span>Email</span>
                                    </a>
                                    <a href="javascript:void(0)" onclick="LedgerconfirmDelete({{ $ledger->id }})" class="hover:text-red-600 flex items-center space-x-1" title="Delete Ledger">
                                        <i class="fas fa-trash"></i><span>Delete</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No ledgers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
            <!-- Email Modal -->
            <div class="modal fade" id="LedgeremailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form id="" action="#" method="post" enctype="multipart/form-data" class="modal-content shadow-lg border-0 rounded-lg">
                        @csrf
        
                        <div class="modal-header bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                            <h5 class="modal-title" id="emailModalLabel">
                                <i class="fas fa-envelope me-2"></i>Send Ledger via Email
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
        
                        <div class="modal-body px-4 py-3">
                            <div class="mb-3">
                                <label for="to_email" class="form-label fw-semibold">To Email<span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="to_email" name="to_email" placeholder="recipient@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="to_name" class="form-label fw-semibold">To Name<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="to_name" name="to_name" placeholder="Enter Name" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter subject here..." required>
                            </div>
        
                            <div class="mb-3">
                                <label for="content" class="form-label fw-semibold">Content/Body <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="content" name="content" rows="3" placeholder="Enter content/body here..." required></textarea>
                            </div>
        
                            <div class="mb-3">
                                <label for="attachment" class="form-label fw-semibold">Attachment</label>
                                <input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                <small class="text-muted">Optional – only PDF, DOC, DOCX, XLS, XLSX supported</small>
                            </div>
                        </div>
        
                        <div class="modal-footer d-flex justify-content-between px-4 py-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Send Email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
           <!-- Ledger Details Modal -->
        <div class="modal fade" id="viewLedgerModal" tabindex="-1" aria-labelledby="viewLedgerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content shadow-lg border-0 rounded-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="viewLedgerModalLabel">
                            <i class="fas fa-file-alt me-2"></i>Ledger Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Loading..........</p>
                    </div>
                
    
                    <div class="modal-footer px-4 py-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white leading-tight">
            Update Invoice
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-white dark:bg-gray-900 p-10 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 space-y-12">
                <form method="POST" action="{{ route('invoice.update', $invoice->id) }}" class="space-y-12">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="invoice_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Invoice Title <span class="text-danger font-bold">*</span>
                            </label>
                            <input type="text" name="invoice_title" value="{{ old('invoice_title', $invoice->title) }}"
                                   class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 py-2 px-4 text-sm shadow-sm" />
                            @error('invoice_title')<div class="text-danger fw-bold"><small>{{ $message }}</small></div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Invoice No <span class="text-danger font-bold">*</span></label>
                            <input type="text" name="invoice_no" value="{{ old('invoice_no', $invoice->invoice_no) }}"
                                   class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 py-2 px-4 text-sm shadow-sm" />
                            @error('invoice_no')<div class="text-danger fw-bold"><small>{{ $message }}</small></div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date <span class="text-danger font-bold">*</span></label>
                            <input type="date" name="invoice_date" value="{{ old('invoice_date', $invoice->invoice_date) }}"
                                   class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 py-2 px-4 text-sm shadow-sm" />
                            @error('invoice_date')<div class="text-danger fw-bold"><small>{{ $message }}</small></div>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Client Details <span class="text-danger font-bold">*</span></label>
                        <textarea name="client_details" rows="3"
                                  class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 py-2 px-4 text-sm shadow-sm">{{ old('client_details', $invoice->client_details) }}</textarea>
                        @error('client_details')<div class="text-danger fw-bold"><small>{{ $message }}</small></div>@enderror
                    </div>

                    <div class="overflow-x-auto">
                        <table id="items-table" class="w-full text-sm border border-gray-300 dark:border-gray-700 shadow-sm">
                            <thead class="bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                                <tr class="text-left">
                                    <th class="p-3 border">S. No</th>
                                    <th class="p-3 border">Description</th>
                                    <th class="p-3 border">Quantity</th>
                                    <th class="p-3 border">Rate</th>
                                    <th class="p-3 border">Amount</th>
                                </tr>
                            </thead>
                            <tbody id="items-tbody" class="text-gray-700 dark:text-gray-100">
                                @foreach ($invoice->invoiceItems  as $index => $item)
                                <tr class="item-row">
                                    <td class="border p-3">{{ $index + 1 }}</td>
                                    <td class="border p-3">
                                        <input type="text" name="item_desc[]" value="{{ $item->description }}" class="w-full bg-transparent outline-none" />
                                    </td>
                                    <td class="border p-3">
                                        <input type="text" name="item_qty[]" value="{{ $item->quantity }}" onkeyup="CalculateTotal()" class="w-full bg-transparent outline-none item_qty" />
                                    </td>
                                    <td class="border p-3">
                                        <input type="text" name="item_rate[]" value="{{ $item->rate }}" onkeyup="CalculateTotal()" class="w-full bg-transparent outline-none item_rate" />
                                    </td>
                                    <td class="border p-3">
                                        <input type="text" name="item_amount[]" value="{{ $item->total }}" readonly class="w-full bg-transparent outline-none item_amount" />
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="button" id="add-item-row" class="mt-4 text-blue-600 hover:text-blue-700 text-sm font-semibold">+ Add Item</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Before Tax</label>
                                <input type="text" name="subtotal" id="subtotal" value="{{ $invoice->total_before_tax }}" readonly class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 py-2 px-4 text-sm" />
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">SGST (9%)</label>
                                    <input type="text" name="sgst" id="sgst" value="{{ $invoice->sgst }}" readonly class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">CGST (9%)</label>
                                    <input type="text" name="cgst" id="cgst" value="{{ $invoice->cgst }}" readonly class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total After Tax</label>
                                <input type="text" name="grand_total" id="grand_total" value="{{ $invoice->total_after_tax }}" readonly class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Amount in Words</label>
                                <input type="text" name="amount_in_words" id="amount_in_words" value="{{ $invoice->amount_in_words }}" readonly class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-300 pt-8">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">🏦 Bank Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bank Name</label>
                                <input type="text" name="bank_name" value="{{ $invoice->bank_name }}" class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Account Number</label>
                                <input type="text" name="account_no" value="{{ $invoice->account_no }}" class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">IFSC Code</label>
                                <input type="text" name="ifsc_code" value="{{ $invoice->ifsc_code }}" class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">GST Number</label>
                                <input type="text" name="gst_no" value="{{ $invoice->gst_no }}" class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                                <textarea name="bank_address" rows="3" class="mt-1 w-full rounded-md border-gray-300 py-2 px-4 text-sm">{{ $invoice->bank_address }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <select name="status" class="w-full border-gray-300 rounded-lg py-2 px-4 text-sm">
                                    <option value="Draft" {{ $invoice->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Completed" {{ $invoice->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Pending" {{ $invoice->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Generated By</label>
                                <input type="text" name="generated_by" value="{{ $invoice->generated_by }}" class="w-full border-gray-300 rounded-lg py-2 px-4 text-sm" />
                            </div>
                        </div>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Update Invoice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

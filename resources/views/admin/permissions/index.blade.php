@extends('layouts.admin')

@section('title', 'Permissions Management')

@section('content')
<div x-data="{ createModalOpen: false }">
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h3 class="font-heading text-xl font-bold">System Permissions</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Define fine-grained access levels for your application resources.</p>
        </div>
        <button @click="createModalOpen = true" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm transition-all shadow-sm shadow-brand-500/30 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Permission
        </button>
    </div>

    <!-- Table Layout -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-max">
            <thead>
                <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 text-sm">
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Permission Name</th>
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Slug</th>
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Description</th>
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($permissions as $permission)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900 dark:text-white">{{ $permission->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <code class="px-2 py-1 text-xs font-semibold rounded-md bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-400 border border-brand-100 dark:border-brand-800">
                                {{ $permission->slug }}
                            </code>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                            {{ $permission->description ?? 'No description provided.' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                            {{ $permission->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Create Permission Modal -->
    <div 
        x-show="createModalOpen"
        x-cloak
        style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto w-full h-full" 
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true">
        
        <!-- Backdrop -->
        <div 
            x-show="createModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" 
            @click="createModalOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div 
                x-show="createModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-200 dark:border-gray-700">
                
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                    <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white" id="modal-title">
                        Create New Permission
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Add a new action privilege to the system.</p>
                </div>
                
                <form action="{{ route('admin.permissions.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Permission Name</label>
                            <input type="text" name="name" id="name" required placeholder="e.g. Publish Article" class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                        </div>
                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug (resource.action)</label>
                            <input type="text" name="slug" id="slug" required placeholder="e.g. article.publish" class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3" placeholder="Explain what this permission allows..." class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white"></textarea>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 flex items-center justify-end gap-3 rounded-b-2xl">
                        <button type="button" @click="createModalOpen = false" class="px-5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors focus:outline-none">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-brand-600 border border-transparent rounded-xl shadow-sm hover:bg-brand-700 transition-colors focus:outline-none">
                            Create Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

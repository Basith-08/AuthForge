@extends('layouts.admin')

@section('title', 'Roles & Permissions')

@section('content')
<div x-data="{ openModals: {}, createModalOpen: false }">
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h3 class="font-heading text-xl font-bold">System Roles</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage what different types of users can see and do.</p>
        </div>
        <button @click="createModalOpen = true" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm transition-all shadow-sm shadow-brand-500/30 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create New Role
        </button>
    </div>

    <!-- Grid Layout -->
    <div class="grid gap-6 lg:grid-cols-3 md:grid-cols-2">
        @foreach($roles as $role)
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden hover:shadow-md transition-shadow group relative flex flex-col">
                <div class="h-2 bg-gradient-to-r from-brand-400 to-brand-600 w-full transform origin-left transition-transform duration-300"></div>
                
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-heading text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $role->slug === 'super-admin' ? 'bg-red-500' : 'bg-brand-500' }}"></span>
                            {{ $role->name }}
                        </h3>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-400 border border-brand-100 dark:border-brand-800">
                            {{ $role->permissions->count() }} Perms
                        </span>
                    </div>
                    
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-6 flex-1">{{ $role->description ?? 'Manage system access and features for this role.' }}</p>
                    
                    <button 
                        @click="openModals[{{ $role->id }}] = true"
                        class="w-full py-2.5 px-4 rounded-xl bg-gray-50 hover:bg-brand-50 text-gray-700 hover:text-brand-600 dark:bg-gray-700/50 dark:hover:bg-brand-900/40 dark:text-gray-300 dark:hover:text-brand-400 font-medium transition-colors text-sm border border-gray-200 dark:border-gray-600 hover:border-brand-200 dark:hover:border-brand-700 outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        Manage Permissions
                    </button>
                </div>
            </div>

            <!-- Modal for role -->
            <div 
                x-show="openModals[{{ $role->id }}]"
                x-cloak
                style="display: none;"
                class="fixed inset-0 z-50 overflow-y-auto" 
                aria-labelledby="modal-title" 
                role="dialog" 
                aria-modal="true">
                
                <!-- Backdrop -->
                <div 
                    x-show="openModals[{{ $role->id }}]"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" 
                    @click="openModals[{{ $role->id }}] = false"></div>

                <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                    <div 
                        x-show="openModals[{{ $role->id }}]"
                        x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-200 dark:border-gray-700">
                        
                        <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                            <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white" id="modal-title">
                                Permissions: {{ $role->name }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Select the resources and actions this role is allowed to access.</p>
                        </div>
                        
                        <form action="{{ route('admin.roles.permissions.update', $role->id) }}" method="POST">
                            @csrf
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[60vh] overflow-y-auto px-2 pb-2">
                                    @foreach($permissions as $permission)
                                        @php
                                            $hasPerm = $role->permissions->contains('id', $permission->id);
                                        @endphp
                                        <label class="relative flex items-start p-4 cursor-pointer rounded-xl border {{ $hasPerm ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-900/10' : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800' }} hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                            <div class="flex h-6 items-center">
                                                <input 
                                                    name="permissions[]" 
                                                    value="{{ $permission->id }}" 
                                                    type="checkbox" 
                                                    {{ $hasPerm ? 'checked' : '' }}
                                                    class="h-5 w-5 rounded border-gray-300 text-brand-600 focus:ring-brand-600 dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-brand-500 dark:focus:ring-offset-gray-800 bg-transparent">
                                            </div>
                                            <div class="ml-3 text-sm leading-6">
                                                <span class="font-medium text-gray-900 dark:text-white block">{{ $permission->name }}</span>
                                                <span class="text-gray-500 dark:text-gray-400 text-xs tracking-wider opacity-75">{{ $permission->slug }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 flex items-center justify-end gap-3">
                                <button type="button" @click="openModals[{{ $role->id }}] = false" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                    Cancel
                                </button>
                                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-brand-600 border border-transparent rounded-xl shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Role Modal -->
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
                        Create New Role
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Define a new system role.</p>
                </div>
                
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role Name</label>
                            <input type="text" name="name" id="name" required class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3" class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white"></textarea>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 flex items-center justify-end gap-3">
                        <button type="button" @click="createModalOpen = false" class="px-5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors focus:outline-none">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-brand-600 border border-transparent rounded-xl shadow-sm hover:bg-brand-700 transition-colors focus:outline-none">
                            Create Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Users Management')

@section('content')
<div x-data="{ openModals: {}, createModalOpen: false }">
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h3 class="font-heading text-xl font-bold">System Users</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage user accounts and assign roles.</p>
        </div>
        <button @click="createModalOpen = true" class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 text-gray-700 dark:text-gray-300 px-5 py-2.5 rounded-xl font-medium text-sm transition-all shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add User
        </button>
    </div>

    <!-- Table Layout -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-max">
            <thead>
                <tr class="bg-gray-50/50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 text-sm">
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">User Details</th>
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100 hidden md:table-cell">Registered</th>
                    <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Assigned Roles</th>
                    <th class="px-6 py-4 font-semibold text-right text-gray-900 dark:text-gray-100 rounded-tr-2xl">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($users as $user)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-100 dark:bg-brand-900/50 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold font-heading uppercase">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 hidden md:table-cell text-sm text-gray-500 dark:text-gray-400">
                            {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Unknown' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-2">
                                @forelse($user->roles as $role)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600 flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $role->slug === 'super-admin' ? 'bg-red-500' : 'bg-brand-500' }}"></span>
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400 dark:text-gray-500 italic">No Roles Assigned</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button 
                                @click="openModals[{{ $user->id }}] = true"
                                class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 transition-colors px-3 py-1.5 rounded-lg hover:bg-brand-50 dark:hover:bg-brand-900/20 outline-none focus:ring-2 focus:ring-brand-500 dark:focus:ring-offset-gray-800">
                                Edit Roles
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modals via Alpine -->
    @foreach($users as $user)
        <div 
            x-show="openModals[{{ $user->id }}]"
            x-cloak
            style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto" 
            aria-labelledby="modal-title" 
            role="dialog" 
            aria-modal="true">
            
            <!-- Backdrop -->
            <div 
                x-show="openModals[{{ $user->id }}]"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" 
                @click="openModals[{{ $user->id }}] = false"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div 
                    x-show="openModals[{{ $user->id }}]"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-200 dark:border-gray-700">
                    
                    <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                        <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white" id="modal-title">
                            Assign Roles to {{ $user->name }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Select the groups of permissions this user should have.</p>
                    </div>
                    
                    <form action="{{ route('admin.users.roles.assign', $user->id) }}" method="POST">
                        @csrf
                        <div class="p-6">
                            <div class="flex flex-col gap-3 py-2">
                                @foreach($roles as $role)
                                    @php
                                        $hasRole = $user->roles->contains('id', $role->id);
                                    @endphp
                                    <label class="relative flex items-center p-4 cursor-pointer rounded-xl border {{ $hasRole ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-900/10' : 'border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800' }} hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <div class="flex h-6 items-center flex-1">
                                            <div class="flex flex-col ml-1 flex-1 text-sm">
                                                <span class="font-medium text-gray-900 dark:text-white">{{ $role->name }}</span>
                                                <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $role->description ?? 'Standard level access.' }}</span>
                                            </div>
                                            <input 
                                                name="roles[]" 
                                                value="{{ $role->id }}" 
                                                type="checkbox" 
                                                {{ $hasRole ? 'checked' : '' }}
                                                class="h-5 w-5 rounded border-gray-300 text-brand-600 focus:ring-brand-600 dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-brand-500 dark:focus:ring-offset-gray-800 bg-transparent ml-auto">
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 flex items-center justify-end gap-3">
                            <button type="button" @click="openModals[{{ $user->id }}] = false" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                Cancel
                            </button>
                            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-brand-600 border border-transparent rounded-xl shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors">
                                Update Roles
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Create User Modal -->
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
                class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl border border-gray-200 dark:border-gray-700">
                
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                    <h3 class="text-xl font-heading font-bold text-gray-900 dark:text-white" id="modal-title">
                        Create New User
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Register a new user account into the system.</p>
                </div>
                
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4 max-h-[60vh] overflow-y-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                                <input type="text" name="name" id="name" required class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                                <input type="email" name="email" id="email" required class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <input type="password" name="password" id="password" required class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 focus:border-brand-500 focus:ring-2 focus:ring-brand-500 focus:ring-opacity-20 transition-all outline-none dark:text-white">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700 mt-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Assign Initial Roles</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($roles as $role)
                                    <label class="relative flex items-center p-3 cursor-pointer rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <input name="roles[]" value="{{ $role->id }}" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-600 dark:border-gray-600 dark:bg-gray-700 bg-transparent">
                                        <div class="ml-3 text-sm">
                                            <span class="font-medium text-gray-900 dark:text-white">{{ $role->name }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/80 flex items-center justify-end gap-3 rounded-b-2xl">
                        <button type="button" @click="createModalOpen = false" class="px-5 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors focus:outline-none">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-brand-600 border border-transparent rounded-xl shadow-sm hover:bg-brand-700 transition-colors focus:outline-none">
                            Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

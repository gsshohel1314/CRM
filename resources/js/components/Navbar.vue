<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();

const signOut = () => {  
    router.post(route('logout'), {}, {
        onBefore: () => confirm('Are you sure you want to log out?'),
    })
}
</script>

<template>
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start rtl:justify-end">
                    <Link :href="route('leads.index')" class="flex ms-2 md:me-24">
                        <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap text-gray-900">{{ page.props?.appName }}</span>
                    </Link>
                </div>

                <div class="flex items-center">
                    <div class="flex items-center ms-3">
                        <div>
                            <button 
                                type="button" 
                                class="flex items-center justify-center text-sm font-bold text-white w-8 h-8 bg-blue-500 rounded-full focus:ring-4 focus:ring-blue-300 hover:bg-blue-600 transition"
                                aria-expanded="false" 
                                data-dropdown-toggle="dropdown-user"
                            >
                                <span class="sr-only">Open user menu</span>
                                {{ page.props?.authUser?.name?.[0]?.toUpperCase() || 'U' }}
                            </button>
                        </div>

                        <div 
                            class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm" 
                            id="dropdown-user"
                        >
                            <div class="px-4 py-3" role="none">
                                <p class="text-sm font-semibold text-gray-900" role="none">{{ page.props?.authUser.name }}</p>
                                <p class="text-xs font-medium text-gray-500 truncate" role="none">{{ page.props?.authUser.email }}</p>
                            </div>
                            <ul class="py-1" role="none">
                                <li>
                                    <button @click="signOut" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Sign out</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>
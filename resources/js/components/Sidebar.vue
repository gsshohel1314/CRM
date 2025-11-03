<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { UserGroupIcon, ArrowLeftStartOnRectangleIcon } from '@heroicons/vue/24/solid';

const page = usePage();

const signOut = () => {  
    router.post(route('logout'), {}, {
        onBefore: () => confirm('Are you sure you want to log out?'),
    })
}
</script>

<template>
    <aside 
        id="logo-sidebar" 
        class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0"
        aria-label="Sidebar"
    >
    <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
        <ul class="space-y-2 font-medium">
            <li>
                <Link :href="route('leads.index')" 
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                    :class="{'bg-gray-100': page.props.currentUrl === route('leads.index')}"
                >
                    <UserGroupIcon class="size-5" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Leads</span>
                </Link>
            </li>

            <li>
                <button @click="signOut" class="flex w-full text-left items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                    <ArrowLeftStartOnRectangleIcon class="size-5" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign Out</span>
                </button>
            </li>
        </ul>
    </div>
    </aside>
</template>
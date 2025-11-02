<script setup>
import { ref } from "vue";
import { Form, Link } from "@inertiajs/vue3";
import AuthLayout from "../../components/layout/AuthLayout.vue";
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'

const showPassword = ref(false);

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};
</script>

<template>
    <AuthLayout>
        <div class="relative p-6 bg-white z-10 sm:p-0">
            <div class="relative flex flex-col justify-center w-full h-screen lg:flex-row">
                <div class="flex flex-col flex-1 w-full lg:w-1/2">
                    <div class="flex flex-col justify-center flex-1 w-full max-w-md mx-auto">
                        <div>
                            <div class="mb-5 sm:mb-8">
                                <h1 class="mb-2 font-bold text-gray-800 text-2xl sm:text-4xl">
                                    Sign In
                                </h1>
                                <p class="text-sm text-gray-500">
                                    Enter your username and password to sign in!
                                </p>
                            </div>

                            <div>
                                <Form :action="route('login.store')" method="post" #default="{errors}">
                                    <div class="space-y-5">
                                        <div>
                                            <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700">Username</label>
                                            <input
                                                type="text"
                                                id="username"
                                                name="username"
                                                placeholder="Enter your username"
                                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                            />
                                            <div v-if="errors.username" class="text-red-600 text-xs">{{ errors.username }}</div>
                                        </div>

                                        <div>
                                            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                                            <div class="relative">
                                                <input
                                                    :type="showPassword ? 'text' : 'password'"
                                                    id="password"
                                                    name="password"
                                                    placeholder="Enter your password"
                                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                                />
                                                <span
                                                    @click="togglePasswordVisibility"
                                                    class="absolute z-30 text-gray-500 -translate-y-1/2 cursor-pointer right-4 top-1/2"
                                                >
                                                    <EyeIcon v-if="!showPassword" class="size-4.5" />
                                                    <EyeSlashIcon v-else class="size-4.5" />
                                                </span>
                                            </div>
                                            <div v-if="errors.password" class="text-red-600 text-xs">{{ errors.password }}</div>
                                        </div>
                                        
                                        <div>
                                            <button
                                                type="submit"
                                                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-blue-500 hover:bg-blue-600"
                                            >
                                                Sign In
                                            </button>
                                        </div>
                                    </div>
                                </Form>

                                <div class="mt-5">
                                    <p class="text-sm font-normal text-center text-gray-700 sm:text-start">
                                        Don't have an account?
                                        <Link
                                            :href="route('register')"
                                            class="text-blue-500 hover:text-blue-600 font-medium"
                                        >
                                            Sign Up
                                        </Link>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthLayout>
</template>

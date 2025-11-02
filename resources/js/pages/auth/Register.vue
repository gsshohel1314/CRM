<script setup>
import { ref } from "vue";
import { Form, Link } from "@inertiajs/vue3";
import AuthLayout from "../../components/layout/AuthLayout.vue";
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

const toggleConfirmPasswordVisibility = () => {
    showConfirmPassword.value = !showConfirmPassword.value;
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
                                    Sign Up
                                </h1>
                                <p class="text-sm text-gray-500">
                                    Enter your personal information to sign up!
                                </p>
                            </div>

                            <div>
                                <Form :action="route('register.store')" method="post" #default="{errors}">
                                    <div class="space-y-5">
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                            <div class="sm:col-span-1">
                                                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Name</label>
                                                <input
                                                    type="text"
                                                    id="name"
                                                    name="name"
                                                    placeholder="Name"
                                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                                />
                                                <div v-if="errors.name" class="text-red-600 text-xs">{{ errors.name }}</div>
                                            </div>

                                            <div class="sm:col-span-1">
                                                <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700">Username</label>
                                                <input
                                                    type="text"
                                                    id="username"
                                                    name="username"
                                                    placeholder="Username"
                                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                                />
                                                <div v-if="errors.username" class="text-red-600 text-xs">{{ errors.username }}</div>
                                            </div>
                                        </div>

                                        <div>
                                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                                            <input
                                                type="text"
                                                id="email"
                                                name="email"
                                                placeholder="Email"
                                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                            />
                                            <div v-if="errors.email" class="text-red-600 text-xs">{{ errors.email }}</div>
                                        </div>

                                        <div>
                                            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                                            <div class="relative">
                                                <input
                                                    :type="showPassword ? 'text' : 'password'"
                                                    id="password"
                                                    name="password"
                                                    placeholder="Password"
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
                                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Confirm Password</label>
                                            <div class="relative">
                                                <input
                                                    :type="showConfirmPassword ? 'text' : 'password'"
                                                    id="password_confirmation"
                                                    name="password_confirmation"
                                                    placeholder="Confirm password"
                                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-3 focus:ring-blue-500/10"
                                                />
                                                <span
                                                    @click="toggleConfirmPasswordVisibility"
                                                    class="absolute z-30 text-gray-500 -translate-y-1/2 cursor-pointer right-4 top-1/2"
                                                >
                                                    <EyeIcon v-if="!showConfirmPassword" class="size-4.5" />
                                                    <EyeSlashIcon v-else class="size-4.5" />
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <button
                                                type="submit"
                                                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-blue-500 hover:bg-blue-600"
                                            >
                                                Sign Up
                                            </button>
                                        </div>
                                    </div>
                                </Form>

                                <div class="mt-5">
                                    <p class="text-sm font-normal text-center text-gray-700 sm:text-start">
                                        Already have an account?
                                        <Link
                                            :href="route('login')"
                                            class="text-blue-500 hover:text-blue-600 font-medium"
                                        >
                                            Sign In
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

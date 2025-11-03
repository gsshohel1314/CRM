<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from "../../Layouts/AdminLayout.vue";
import Modal from "../../components/Modal.vue";
import LeadForm from "../../components/LeadForm.vue";
import LeadShow from '../../components/LeadShow.vue';
import { 
    EyeIcon, 
    PencilSquareIcon, 
    TrashIcon, 
} from "@heroicons/vue/24/solid";

const props = defineProps({
    leads: Object,
    filters: Object
});

const statuses = ['New Lead', 'In Followup', 'Potential', 'High Potential', 'Converted', 'Unqualified', 'Lost'];

const form = useForm({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    followup_date: props.filters.followup_date ?? '',
});

const search = () => {
    form.get(route('leads.index'), {
        preserveState: true,
        replace: true,
        preserveScroll: true,
    });
};

const reset = () => {
    form.reset();
    router.get(route('leads.index'), {}, {
        replace: true,
        preserveScroll: true
    });
};

const showDetailsModal = ref(false);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const selectedLead = ref(null);

const openDetailsModal = (lead) => {
    selectedLead.value = lead;
    showDetailsModal.value = true;
};

const openCreateModal = () => {
    showCreateModal.value = true;
};

const openEditModal = (lead) => {
    selectedLead.value = lead;
    showEditModal.value = true;
};

const closeModals = () => {
    showDetailsModal.value = false;
    showCreateModal.value = false;
    showEditModal.value = false;
    selectedLead.value = null;
};

const handleSubmitted = () => {
    closeModals();
};

const leadDelete = (lead) => {
    router.delete(route('leads.destroy', lead), {
        onBefore: () => confirm('Are you sure you want to delete this lead?'),
    })
};

const changePage = (url) => {
    if (!url) return;
    router.get(url, {}, { 
        preserveState: true, 
        replace: true,
        preserveScroll: true 
    });
};
</script>

<template>
    <AdminLayout>
        <div class="p-4 bg-white rounded-lg shadow-md w-full sm:max-w-full lg:max-w-6xl xl:max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-700">Leads List</h2>
                <button @click="openCreateModal" type="button" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm px-4 py-2">Add New</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <input 
                    v-model="form.search" 
                    @input="search" 
                    placeholder="Search..." 
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2" 
                >
                <select 
                    v-model="form.status" 
                    @change="search" 
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2"
                >
                    <option value="">All Status</option>
                    <option v-for="status in statuses" :value="status">{{ status }}</option>
                </select>
                <input 
                    type="date" 
                    v-model="form.followup_date" 
                    @change="search" 
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2"
                >
                <button @click="reset" class="text-white bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm">Reset</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg">
                    <thead class="text-xs uppercase bg-gray-100 text-gray-600">
                        <tr>
                            <th scope="col" class="px-6 py-3">#</th>
                            <th scope="col" class="px-6 py-3">Customer Name</th>
                            <th scope="col" class="px-6 py-3">Company Name</th>
                            <th scope="col" class="px-6 py-3">Followup Date</th>
                            <th scope="col" class="px-6 py-3">Priority</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(lead,index) in props.leads.data" :key="lead.id" class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-3">{{ props.leads.from + index }}</td>
                            <td class="px-6 py-3">
                                <p class="font-semibold">{{ lead.customer_name }}</p>
                                <p>{{ lead.phone }}</p>
                            </td>
                            <td class="px-6 py-3">{{ lead.company_name }}</td>
                            <td class="px-6 py-3">{{ lead.formatted_followup_date }}</td>
                            <td class="px-6 py-3">
                                <span
                                    :class="{
                                        'bg-red-100 text-red-800': lead.priority === 'High',
                                        'bg-yellow-100 text-yellow-800': lead.priority === 'Medium',
                                        'bg-green-100 text-green-800': lead.priority === 'Low',
                                    }"
                                    class="px-2 py-1 text-xs font-semibold rounded-full"
                                >
                                    {{ lead.priority }}
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <span
                                    :class="{
                                        'bg-blue-100 text-blue-800': lead.status === 'New Lead',
                                        'bg-indigo-100 text-indigo-800': lead.status === 'In Followup',
                                        'bg-yellow-100 text-yellow-800': lead.status === 'Potential',
                                        'bg-orange-100 text-orange-800': lead.status === 'High Potential',
                                        'bg-green-100 text-green-800': lead.status === 'Converted',
                                        'bg-gray-100 text-gray-800': lead.status === 'Unqualified',
                                        'bg-red-100 text-red-800': lead.status === 'Lost'
                                    }"
                                    class="px-2 py-1 text-xs font-semibold rounded-full"
                                >
                                    {{ lead.status }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right space-x-1">
                                <button @click="openDetailsModal(lead)" class="p-1 bg-blue-100 hover:bg-blue-200 text-blue-500 hover:text-blue-600 rounded-sm">
                                    <EyeIcon class="size-4" />
                                </button>
                                <button @click="openEditModal(lead)" class="p-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-500 hover:text-yellow-600 rounded-sm">
                                    <PencilSquareIcon class="size-4" />
                                </button>
                                <button @click="leadDelete(lead)" class="p-1 bg-red-100 hover:bg-red-200 text-red-500 hover:text-red-600 rounded-sm">
                                    <TrashIcon class="size-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between mt-6 gap-4">
                <p class="text-sm text-gray-600">
                    Showing 
                    <span class="font-semibold">{{ leads.from || 0 }}</span>–
                    <span class="font-semibold">{{ leads.to || 0 }}</span> 
                    of 
                    <span class="font-semibold">{{ leads.total }}</span> 
                    entries
                </p>

                <nav class="flex items-center space-x-1">
                    <template v-for="link in leads.links" :key="link.label">
                        <button
                            v-if="link.url"
                            @click="changePage(link.url)"
                            class="px-3 py-1.5 text-sm rounded transition"
                            :class="link.active ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            v-html="link.label"
                        />
                        <span v-else class="px-2 text-gray-400" v-html="link.label" />
                    </template>
                </nav>
            </div>
        </div>

        <!-- Details Modal -->
        <Modal :show="showDetailsModal" title="Lead details" @close="closeModals">
            <LeadShow :lead="selectedLead" />
        </Modal>

        <!-- Create Modal -->
        <Modal :show="showCreateModal" title="Create New Lead" @close="closeModals">
            <LeadForm mode="create" @submitted="handleSubmitted"/>
        </Modal>

        <!-- Edit Modal -->
        <Modal :show="showEditModal" title="Edit Lead" @close="closeModals">
            <LeadForm :lead="selectedLead" mode="edit" @submitted="handleSubmitted" />
        </Modal>
    </AdminLayout>
</template>
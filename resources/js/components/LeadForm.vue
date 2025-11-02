<script setup>
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    lead: {
        type: Object,
        default: () => ({})
    },
    mode: {
        type: String,
        default: 'create'
    }
});

const emit = defineEmits(['submitted']);

const priorities = ['High', 'Medium', 'Low'];
const statuses = ['New Lead', 'In Followup', 'Potential', 'High Potential', 'Converted', 'Unqualified', 'Lost'];

const form = useForm({
    customer_name: props.lead.customer_name || '',
    phone: props.lead.phone || '',
    company_name: props.lead.company_name || '',
    company_address: props.lead.company_address || '',
    lead_details: props.lead.lead_details || '',
    followup_date: props.lead.followup_date || '',
    priority: props.lead.priority || 'Medium',
    status: props.mode === 'create' ? 'New Lead' : (props.lead.status || 'New Lead'),
    note: props.mode === 'create' ? 'Lead created' : (props.lead.note || ''),
});

const submit = () => {
    if (props.mode === 'create') {
        form.post(route('leads.store'), {
            onSuccess: () => {
                form.reset();
                form.status = 'New Lead';
                emit('submitted');
            }
        });
    } else {
        form.put(route('leads.update', props.lead.id), {
            onSuccess: () => emit('submitted')
        });
    }
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="grid gap-4 mb-4 grid-cols-2">
            <div class="col-span-2 sm:col-span-1">
                <label for="customer_name" class="block mb-2 text-sm font-medium text-gray-900">Customer Name</label>
                <input 
                    type="text" 
                    v-model="form.customer_name" 
                    placeholder="Customer name"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                >
                <div v-if="form.errors.customer_name" class="text-red-600 text-xs">{{ form.errors.customer_name }}</div>
            </div>

            <div class="col-span-2 sm:col-span-1">
                <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone</label>
                <input 
                    type="text" 
                    v-model="form.phone" 
                    placeholder="Phone"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                >
                <div v-if="form.errors.phone" class="text-red-600 text-xs">{{ form.errors.phone }}</div>
            </div>

            <div class="col-span-2">
                <label for="company_name" class="block mb-2 text-sm font-medium text-gray-900">Company Name</label>
                <input 
                    type="text" 
                    v-model="form.company_name" 
                    placeholder="Company name"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                >
                <div v-if="form.errors.company_name" class="text-red-600 text-xs">{{ form.errors.company_name }}</div>
            </div>

            <div class="col-span-2">
                <label for="company_address" class="block mb-2 text-sm font-medium text-gray-900">Company Address</label>
                <input 
                    type="text" 
                    v-model="form.company_address" 
                    placeholder="Company address"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                >
                <div v-if="form.errors.company_address" class="text-red-600 text-xs">{{ form.errors.company_address }}</div>
            </div>

            <div class="col-span-2">
                <label for="lead_details" class="block mb-2 text-sm font-medium text-gray-900">Lead Details</label>
                <textarea
                    v-model="form.lead_details"
                    rows="3" 
                    placeholder="Write lead details here"
                    class="block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" 
                ></textarea>
                <div v-if="form.errors.lead_details" class="text-red-600 text-xs">{{ form.errors.lead_details }}</div>
            </div>

            <div class="col-span-2 sm:col-span-1">
                <label for="followup_date" class="block mb-2 text-sm font-medium text-gray-900">Followup Date</label>
                <input 
                    type="date" 
                    v-model="form.followup_date"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                >
                <div v-if="form.errors.followup_date" class="text-red-600 text-xs">{{ form.errors.followup_date }}</div>
            </div>

            <div class="col-span-2 sm:col-span-1">
                <label for="priority" class="block mb-2 text-sm font-medium text-gray-900">Priority</label>
                <select
                    v-model="form.priority"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                >
                    <option value="" disabled>Select one</option>
                    <option v-for="priority in priorities" :value="priority">{{ priority }}</option>
                </select>
                <div v-if="form.errors.priority" class="text-red-600 text-xs">{{ form.errors.priority }}</div>
            </div>

            <div v-if="mode === 'edit'" class="col-span-2 sm:col-span-1">
                <label for="status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                <select
                    v-model="form.status"
                    class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                >
                    <option value="" disabled>Select one</option>
                    <option v-for="status in statuses" :value="status">{{ status }}</option>
                </select>
                <div v-if="form.errors.status" class="text-red-600 text-xs">{{ form.errors.status }}</div>
            </div>

            <div v-if="mode === 'edit'" class="col-span-2 sm:col-span-1">
                <label for="note" class="block mb-2 text-sm font-medium text-gray-900">Update Note</label>
                <textarea
                    v-model="form.note"
                    rows="1"
                    placeholder="Write what changed or what was discussed..."
                    class="block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                ></textarea>
                <div v-if="form.errors.note" class="text-red-600 text-xs mt-1">{{ form.errors.note }}</div>
            </div>
        </div>

        <button 
            type="submit" 
            class="text-white inline-flex items-center bg-blue-500 hover:bg-blue-600 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
        >
            {{ mode === 'create' ? 'Create' : 'Update' }}
        </button>
    </form>
</template>
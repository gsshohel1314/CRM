<script setup>
const props = defineProps({
    lead: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <table class="w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg">
        <tbody>
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Customer Name</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.customer_name }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Phone</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.phone }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Company Name</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.company_name ?? 'N/A' }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Company Address</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.company_address ?? 'N/A' }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Lead Details</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.lead_details ?? 'N/A' }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Followup Date</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.formatted_followup_date }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Priority</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">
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
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Status</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">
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
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Creator</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.user.name }}</td>
            </tr>

            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Last Update Date</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.formatted_updated_at }}</td>
            </tr>
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2 w-48 font-semibold">Last Update Date</td>
                <td class="px-3 py-2 w-8 font-semibold">:</td>
                <td class="px-3 py-2">{{ lead.formatted_updated_at }}</td>
            </tr>
        </tbody>
    </table>

    <h1 class="mt-6 mb-1.5 font-bold underline underline-offset-4">Lead history:</h1>

    <table class="w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg">
        <thead class="text-xs uppercase bg-gray-100 text-gray-600">
            <tr>
                <th scope="col" class="px-3 py-2">#</th>
                <th scope="col" class="px-3 py-2">Followup Date</th>
                <th scope="col" class="px-3 py-2">Note</th>
                <th scope="col" class="px-3 py-2">Created By</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(history,index) in lead.lead_histories" :key="history.id" class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-3 py-2">{{ index + 1 }}</td>
                <td class="px-3 py-2">{{ history.formatted_followup_date }}</td>
                <td class="px-3 py-2">{{ history.note }}</td>
                <td class="px-3 py-2">{{ lead.user.name }}</td>
            </tr>
        </tbody>
    </table>
</template>
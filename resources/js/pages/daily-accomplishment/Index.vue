<script setup lang="ts">
import { onMounted, ref } from 'vue'
import $ from 'jquery'
import 'datatables.net-dt/css/jquery.dataTables.css'
import 'datatables.net'

const tableRef = ref<HTMLTableElement | null>(null)

onMounted(() => {
  $(tableRef.value).DataTable({
    processing: true,
    serverSide: true,
    ajax: '/daily-accomplishment/data',
    columns: [
      { data: 'id', name: 'id' },
      { data: 'date', name: 'date' },
      { data: 'user', name: 'user' },
    ],
    pageLength: 10,
    responsive: true,
  })
})
</script>

<template>
  <div class="p-4">
    <table ref="tableRef" class="display w-full">
      <thead>
        <tr>
          <th>ID</th>
          <th>Date</th>
          <th>User</th>
        </tr>
      </thead>
    </table>
  </div>
</template>

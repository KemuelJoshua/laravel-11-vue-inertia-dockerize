<script setup lang="ts">
import { ref } from 'vue'
import CreateDialog from '@/components/crus/CreateDialog.vue'
import { useForm } from '@inertiajs/vue3'
import { useToast } from 'vue-toastification'
import Editor from '@tinymce/tinymce-vue'
import { Input } from '@/components/ui/input'
import InputError from '@/components/InputError.vue'
import { Label } from '@/components/ui/label'
import { Button } from '@/components/ui/button'
import { DialogFooter } from '@/components/ui/dialog'

// Utility to format today's date as YYYY-MM-DD
const today = new Date().toISOString().split('T')[0]

const toast = useToast()
const open = ref(false)

// Initialize form with today’s date
const form = useForm({
  date: today,
  accomplishment: '',
})

const submitForm = async () => {
  form.post('/daily-accomplishment', {
    headers: { 'X-Inertia': 'false' },
    onSuccess: () => {
      toast.success('Accomplishment logged!')
      form.reset()
      open.value = false 
    }
  })
}
</script>

<template>
  <CreateDialog
    v-model="open"
    title="Log Today's Triumph 🏆"
    description="What did you conquer today? Share your wins!"
  >
    <form @submit.prevent="submitForm" class="space-y-6">
      <!-- Date -->
      <div class="grid gap-2">
        <Label for="date">Date</Label>
        <Input
          id="date"
          type="date"
          v-model="form.date"
          :class="form.errors.date ? 'border-red-500' : ''"
        />
        <InputError :message="form.errors.date" />
      </div>

      <!-- Accomplishment -->
      <div class="grid gap-2">
        <Label for="accomplishment">Accomplishment</Label>
        <Editor
          id="accomplishment"
          v-model="form.accomplishment"
          api-key="p5ss9ydeyp5ywhnagvyy4cmnu0e3qz36vuiggx86gz5o0xpn"
          :init="{
            height: 200,
            menubar: false,
            plugins: ['lists', 'autolink', 'paste'],
            toolbar: 'undo redo | bold italic underline | bullist numlist | link table'
          }"
          :class="form.errors.accomplishment ? '!border-red-500' : ''"
        />
        <InputError :message="form.errors.accomplishment" />
      </div>

      <DialogFooter class="gap-2">
        <Button
          type="button"
          variant="secondary"
          @click="open = false"
        >
          Cancel
        </Button>
        <Button type="submit" :disabled="form.processing" class="bg-purple-500 hover:bg-purple-700">
          Add ko na to
        </Button>
      </DialogFooter>
    </form>
  </CreateDialog>
</template>

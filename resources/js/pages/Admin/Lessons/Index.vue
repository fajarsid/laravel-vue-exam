<script setup lang="ts">
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/components/ui/dialog';
import { type BreadcrumbItem } from '@/types';

interface Lesson {
  id: number;
  title: string;
  created_at: string;
}

interface LessonsProps {
  data: Lesson[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  links: any[];
}

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Lessons', href: '/admin/lessons' }];

// Props
const props = defineProps<{
  lessons: LessonsProps;
}>();

const lessons = ref<Lesson[]>(props.lessons.data || []);

// Form state
const form = useForm({ title: '' });
const editingLessonId = ref<number | null>(null);
const isDialogOpen = ref(false);

// Delete dialog state
const isDeleteDialogOpen = ref(false);
const deletingLessonId = ref<number | null>(null);

// Open create modal
function openCreateModal() {
  form.reset();
  editingLessonId.value = null;
  isDialogOpen.value = true;
}

// Open edit modal
function openEditModal(lesson: Lesson) {
  form.title = lesson.title;
  editingLessonId.value = lesson.id;
  isDialogOpen.value = true;
}

// Submit create/edit
function submitForm() {
  if (!form.title.trim()) return;

  if (editingLessonId.value !== null) {
    form.put(route('admin.lessons.update', editingLessonId.value), {
      onSuccess: () => {
        isDialogOpen.value = false;
        form.reset();
        editingLessonId.value = null;
      },
    });
  } else {
    form.post(route('admin.lessons.store'), {
      onSuccess: () => {
        isDialogOpen.value = false;
        form.reset();
      },
    });
  }
}

// Open delete dialog
function openDeleteDialog(id: number) {
  deletingLessonId.value = id;
  isDeleteDialogOpen.value = true;
}

// Confirm delete
function confirmDelete() {
  if (deletingLessonId.value === null) return;

  router.delete(route('admin.lessons.destroy', deletingLessonId.value), {
    onSuccess: () => {
      isDeleteDialogOpen.value = false;
      deletingLessonId.value = null;
      // Refresh data if needed
      router.reload({ only: ['lessons'] });
    },
  });
}
</script>

<template>
  <Head title="Manage Lessons" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 flex flex-col gap-6">
      <!-- Header -->
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Manage Lessons</h1>
        <Button class=" text-white" @click="openCreateModal">
          + Add Lesson
        </Button>
      </div>

      <!-- Table -->
      <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="lesson in lessons" :key="lesson.id">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ lesson.title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ new Date(lesson.created_at).toLocaleDateString('en-US') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-right">
                  <div class="flex justify-end space-x-2">
                    <Button variant="outline" size="sm" @click="openEditModal(lesson)">
                      Edit
                    </Button>
                    <Button variant="destructive" size="sm" @click="openDeleteDialog(lesson.id)">
                      Delete
                    </Button>
                  </div>
                </td>
              </tr>
              <tr v-if="lessons.length === 0">
                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">
                  No lessons found
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <Dialog v-model:open="isDialogOpen">
        <DialogContent class="sm:max-w-lg">
          <DialogHeader>
            <DialogTitle>{{ editingLessonId !== null ? 'Edit Lesson' : 'Add Lesson' }}</DialogTitle>
          </DialogHeader>
          <div class="grid gap-2 py-4">
            <label for="title" class="text-sm font-medium text-gray-700">Lesson Title</label>
            <input
              id="title"
              type="text"
              v-model="form.title"
              placeholder="Enter lesson title"
              class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 "
            />
          </div>
          <DialogFooter>
            <Button variant="outline" @click="isDialogOpen = false">Cancel</Button>
            <Button @click="submitForm" >
              {{ editingLessonId !== null ? 'Update' : 'Save' }}
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>

      <!-- Delete Confirmation Dialog -->
      <Dialog v-model:open="isDeleteDialogOpen">
        <DialogContent class="sm:max-w-md">
          <DialogHeader>
            <DialogTitle>Delete Confirmation</DialogTitle>
          </DialogHeader>
          <div class="py-4">
            Are you sure you want to delete this lesson?
          </div>
          <DialogFooter>
            <Button variant="outline" @click="isDeleteDialogOpen = false">Cancel</Button>
            <Button variant="destructive" @click="confirmDelete">Delete</Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  </AppLayout>
</template>

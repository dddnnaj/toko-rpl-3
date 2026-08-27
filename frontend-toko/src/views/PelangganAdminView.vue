<script setup>
import { onMounted, ref } from 'vue'
import AdminLayout from '../components/AdminLayout.vue'
import api from '../utils/api'

const pelanggans = ref([])
const loading = ref(true)
const errorMessage = ref('')
const showForm = ref(false)
const saving = ref(false)
const deletingId = ref(null)
const isEdit = ref(false)
const form = ref({
  id: null,
  nama_pelanggan: '',
  alamat: ''
})

const fetchPelanggans = async () => {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await api.get('/pelanggan')
    pelanggans.value = response.data.data || []
  } catch (error) {
    console.error('Gagal mengambil pelanggan', error)
    errorMessage.value = error.response?.data?.message || 'Gagal memuat data pelanggan.'
  } finally {
    loading.value = false
  }
}

onMounted(fetchPelanggans)

const openAddForm = () => {
  isEdit.value = false
  form.value = { id: null, nama_pelanggan: '', alamat: '' }
  errorMessage.value = ''
  showForm.value = true
}

const openEditForm = (pelanggan) => {
  isEdit.value = true
  form.value = { ...pelanggan }
  errorMessage.value = ''
  showForm.value = true
}

const savePelanggan = async () => {
  saving.value = true
  errorMessage.value = ''

  try {
    if (isEdit.value) {
      await api.put(`/pelanggan/${form.value.id}`, form.value)
    } else {
      await api.post('/pelanggan', form.value)
    }
    showForm.value = false
    await fetchPelanggans()
  } catch (error) {
    console.error('Gagal menyimpan pelanggan', error)
    errorMessage.value = error.response?.data?.message || 'Gagal menyimpan pelanggan.'
  } finally {
    saving.value = false
  }
}

const hapusPelanggan = async (id) => {
  if (!confirm('Yakin ingin menghapus pelanggan ini?')) {
    return
  }

  deletingId.value = id
  errorMessage.value = ''

  try {
    await api.delete(`/pelanggan/${id}`)
    await fetchPelanggans()
  } catch (error) {
    console.error('Gagal menghapus pelanggan', error)
    errorMessage.value = error.response?.data?.message || 'Gagal menghapus pelanggan.'
  } finally {
    deletingId.value = null
  }
}
</script>

<template>
  <AdminLayout>
    <div class="fade-in">
      <div class="d-flex justify-between align-center" style="margin-bottom: 1.5rem;">
        <div>
          <h2>Daftar Pelanggan</h2>
          <p class="text-muted" style="margin-top: 0.35rem;">Data pelanggan yang terdaftar di toko.</p>
        </div>
        <div class="d-flex gap-2">
          <button v-if="!showForm" @click="openAddForm" class="btn btn-primary">
            + Tambah Pelanggan
          </button>
          <button @click="fetchPelanggans" class="btn btn-secondary" :disabled="loading || saving">
            {{ loading ? 'Memuat...' : 'Refresh' }}
          </button>
        </div>
      </div>

      <div v-if="errorMessage" class="alert alert-danger">
        {{ errorMessage }}
      </div>

      <div v-if="showForm" class="glass-card form-card">
        <div class="d-flex justify-between align-center">
          <h3>{{ isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}</h3>
          <button type="button" @click="showForm = false" class="btn btn-secondary">Batal</button>
        </div>

        <form @submit.prevent="savePelanggan" class="customer-form">
          <div class="form-group">
            <label for="nama-pelanggan" class="form-label">Nama Pelanggan</label>
            <input
              id="nama-pelanggan"
              v-model="form.nama_pelanggan"
              type="text"
              class="form-control"
              placeholder="Masukkan nama pelanggan"
              required
            >
          </div>

          <div class="form-group">
            <label for="alamat-pelanggan" class="form-label">Alamat</label>
            <textarea
              id="alamat-pelanggan"
              v-model="form.alamat"
              class="form-control"
              rows="3"
              placeholder="Masukkan alamat pelanggan"
              required
            ></textarea>
          </div>

          <div style="text-align: right;">
            <button type="submit" class="btn btn-primary" :disabled="saving">
              {{ saving ? 'Menyimpan...' : 'Simpan Pelanggan' }}
            </button>
          </div>
        </form>
      </div>

      <div class="glass-card table-responsive">
        <div v-if="loading" class="text-center text-muted" style="padding: 2rem;">Memuat data pelanggan...</div>
        <table v-else>
          <thead>
            <tr>
              <th style="width: 80px;">ID</th>
              <th>Nama Pelanggan</th>
              <th>Alamat</th>
              <th style="text-align: right; width: 180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="pelanggan in pelanggans" :key="pelanggan.id">
              <td>{{ pelanggan.id }}</td>
              <td><strong>{{ pelanggan.nama_pelanggan }}</strong></td>
              <td>{{ pelanggan.alamat }}</td>
              <td style="text-align: right;">
                <div class="d-flex gap-2" style="justify-content: flex-end;">
                  <button @click="openEditForm(pelanggan)" class="btn btn-secondary action-button" :disabled="saving || deletingId !== null">
                    Edit
                  </button>
                  <button @click="hapusPelanggan(pelanggan.id)" class="btn btn-danger action-button" :disabled="saving || deletingId !== null">
                    {{ deletingId === pelanggan.id ? 'Menghapus...' : 'Hapus' }}
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="pelanggans.length === 0">
              <td colspan="4" class="text-center text-muted" style="padding: 2rem;">Belum ada pelanggan.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<style scoped>
.alert {
  padding: 0.75rem 1rem;
  border-radius: var(--radius-md);
  margin-bottom: 1.5rem;
  font-size: 0.875rem;
}

.alert-danger {
  background-color: rgba(239, 68, 68, 0.1);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.2);
}

.form-card {
  margin-bottom: 2rem;
}

.form-card h3 {
  margin: 0;
}

.customer-form {
  margin-top: 1.5rem;
}

.action-button {
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
}
</style>

<template>
  <div class="container mt-4">
    <h2 class="mb-3">🔄 Ticket Escalation</h2>
    
    <div v-if="loading" class="alert alert-info">Loading tickets...</div>
    
    <table class="table table-bordered table-striped" v-else>
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Subject</th>
          <th>Priority</th>
          <th>Status</th>
          <th>Escalated At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="ticket in tickets" :key="ticket.id">
          <td>{{ ticket.id }}</td>
          <td>{{ ticket.subject }}</td>
          <td>
            <span class="badge" :class="{
              'bg-success': ticket.priority === 'low',
              'bg-warning': ticket.priority === 'medium',
              'bg-danger': ticket.priority === 'high'
            }">{{ ticket.priority }}</span>
          </td>
          <td>
            <span class="badge" :class="{
              'bg-primary': ticket.status === 'open',
              'bg-info': ticket.status === 'in_progress',
              'bg-secondary': ticket.status === 'resolved',
              'bg-dark': ticket.status === 'closed',
              'bg-danger': ticket.status === 'escalated'
            }">{{ ticket.status }}</span>
          </td>
          <td>{{ ticket.escalated_at || '-' }}</td>
          <td>
            <button 
              class="btn btn-warning btn-sm"
              :disabled="ticket.status === 'escalated' || isProcessing"
              @click="escalate(ticket.id)"
            >
              🚀 Escalate
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="message" class="alert alert-success mt-3">{{ message }}</div>
    <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      tickets: [],
      loading: true,
      isProcessing: false,
      message: '',
      error: '',
    };
  },
  mounted() {
    this.fetchTickets();
  },
  methods: {
    fetchTickets() {
      this.loading = true;
      axios.get('http://localhost:8000/api/tickets')
        .then(response => {
          this.tickets = response.data.data;
        })
        .catch(() => {
          this.error = 'Failed to load tickets.';
        })
        .finally(() => {
          this.loading = false;
        });
    },
    escalate(ticketId) {
      this.isProcessing = true;
      this.message = '';
      this.error = '';
      
      axios.post(`http://localhost:8000/api/tickets/${ticketId}/escalate`)
        .then(response => {
          this.message = `✅ Ticket ${ticketId} escalated successfully!`;
          // تحديث التذكرة في القائمة
          const index = this.tickets.findIndex(t => t.id === ticketId);
          if (index !== -1) {
            this.tickets[index] = response.data.data;
          }
        })
        .catch(err => {
          this.error = err.response?.data?.error || '❌ Escalation failed.';
        })
        .finally(() => {
          this.isProcessing = false;
        });
    }
  }
};
</script>

<style scoped>
.badge {
  font-size: 0.85rem;
  padding: 0.4rem 0.7rem;
}
</style>
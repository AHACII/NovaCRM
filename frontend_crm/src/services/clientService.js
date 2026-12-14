import api from './api'

const getAll = async () => {
  const response = await api.get('/clients')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/clients/${id}`)
  return response.data
}

const getHistoriqueRenouvellements = async (id) => {
  const response = await api.get(`/clients/${id}/renouvellements`)
  return response.data
}

const getHistoriquePaiements = async (id) => {
  const response = await api.get(`/clients/${id}/paiements`)
  return response.data
}

const create = async (client) => {
  const response = await api.post('/clients', client)
  return response.data
}

const update = async (id, client) => {
  const response = await api.put(`/clients/${id}`, client)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/clients/${id}`)
  return response.data
}

export default {
  getAll,
  getById,
  getHistoriqueRenouvellements,
  getHistoriquePaiements,
  create,
  update,
  remove,
}
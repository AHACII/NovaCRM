import api from './api'

const getAll = async () => {
  const response = await api.get('/abonnements')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/abonnements/${id}`)
  return response.data
}

const create = async (abonnement) => {
  const response = await api.post('/abonnements', abonnement)
  return response.data
}

const update = async (id, abonnement) => {
  const response = await api.put(`/abonnements/${id}`, abonnement)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/abonnements/${id}`)
  return response.data
}

const renouveler = async (id, data) => {
  const response = await api.post(`/abonnements/${id}/renouveler`, data)
  return response.data
}

export default {
  getAll,
  getById,
  create,
  update,
  remove,
  renouveler,
}
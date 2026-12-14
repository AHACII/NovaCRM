import api from './api'

const getAll = async () => {
  const response = await api.get('/paiements')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/paiements/${id}`)
  return response.data
}

const create = async (paiement) => {
  const response = await api.post('/paiements', paiement)
  return response.data
}

const update = async (id, paiement) => {
  const response = await api.put(`/paiements/${id}`, paiement)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/paiements/${id}`)
  return response.data
}

export default {
  getAll,
  getById,
  create,
  update,
  remove,
}
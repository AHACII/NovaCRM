import api from '@/services/api'

const getAll = async () => {
  const response = await api.get('/relance-whatsapp')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/relance-whatsapp/${id}`)
  return response.data
}

const create = async (relance) => {
  const response = await api.post('/relance-whatsapp', relance)
  return response.data
}

const update = async (id, relance) => {
  const response = await api.put(`/relance-whatsapp/${id}`, relance)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/relance-whatsapp/${id}`)
  return response.data
}

export default {
  getAll,
  getById,
  create,
  update,
  remove,
}
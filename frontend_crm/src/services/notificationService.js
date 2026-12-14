import api from '@/services/api'

const getAll = async () => {
  const response = await api.get('/notifications')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/notifications/${id}`)
  return response.data
}

const create = async (notification) => {
  const response = await api.post('/notifications', notification)
  return response.data
}

const update = async (id, notification) => {
  const response = await api.put(`/notifications/${id}`, notification)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/notifications/${id}`)
  return response.data
}

export default {
  getAll,
  getById,
  create,
  update,
  remove,
}
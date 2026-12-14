import api from './api'

const getAll = async () => {
  const response = await api.get('/roles')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/roles/${id}`)
  return response.data
}

const create = async (role) => {
  const response = await api.post('/roles', role)
  return response.data
}

const update = async (id, role) => {
  const response = await api.put(`/roles/${id}`, role)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/roles/${id}`)
  return response.data
}

const getPermissions = async () => {
  const response = await api.get('/permissions/grouped')
  return response.data
}


export default {
  getAll,
  getById,
  create,
  update,
  remove,
  getPermissions,
}
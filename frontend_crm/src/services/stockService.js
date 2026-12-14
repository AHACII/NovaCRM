import api from './api'

const getAll = async () => {
  const response = await api.get('/stocks')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/stocks/${id}`)
  return response.data
}

const create = async (stock) => {
  const response = await api.post('/stocks', stock)
  return response.data
}

const update = async (id, stock) => {
  const response = await api.put(`/stocks/${id}`, stock)
  return response.data
}

const alimenter = async (id, quantite) => {
  const response = await api.patch(`/stocks/${id}/alimenter`, {
    quantite,
  })

  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/stocks/${id}`)
  return response.data
}

export default {
  getAll,
  getById,
  create,
  update,
  alimenter,
  remove,
}
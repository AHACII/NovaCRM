import api from './api'

const getAll = async () => {
  const response = await api.get('/revendeurs')
  return response.data
}

const create = async (revendeur) => {
  const response = await api.post('/revendeurs', revendeur)
  return response.data
}

const update = async (id, revendeur) => {
  const response = await api.put(`/revendeurs/${id}`, revendeur)
  return response.data
}

const alimenterCredit = async (id, data) => {
  const response = await api.post(
    `/revendeurs/${id}/alimenter-credit`,
    data,
  )

  return response.data
}

const getMouvementsCredit = async (id) => {
  const response = await api.get(`/revendeurs/${id}/mouvements-credit`)

  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/revendeurs/${id}`)
  return response.data
}

const getPaiements = async (id) => {
  const response = await api.get(`/revendeurs/${id}/paiements`)
  return response.data
}

export default {
  getAll,
  create,
  update,
  remove,
  alimenterCredit,
  getMouvementsCredit,
  getPaiements,
}
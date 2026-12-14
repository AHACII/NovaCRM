import api from './api'

const getAll = async () => {
  const response = await api.get('/fournisseurs')
  return response.data
}

const create = async (fournisseur) => {
  const response = await api.post('/fournisseurs', fournisseur)
  return response.data
}

const update = async (id, fournisseur) => {
  const response = await api.put(`/fournisseurs/${id}`, fournisseur)
  return response.data
}

const remove = async (id) => {
  const response = await api.delete(`/fournisseurs/${id}`)
  return response.data
}

const alimenterCredit = async (id, data) => {
  const response = await api.post(`/fournisseurs/${id}/alimenter-credit`, data)
  return response.data
}

const getMouvementsCredit = async (id) => {
  const response = await api.get(`/fournisseurs/${id}/mouvements-credit`)
  return response.data
}

const getPaiements = async (id) => {
  const response = await api.get(`/fournisseurs/${id}/paiements`)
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
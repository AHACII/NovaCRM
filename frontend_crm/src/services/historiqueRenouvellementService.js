import api from './api'

const getAll = async () => {
  const response = await api.get('/historique-renouvellements')
  return response.data
}

const getById = async (id) => {
  const response = await api.get(`/historique-renouvellements/${id}`)
  return response.data
}
const getByAbonnement = async (id) => {
  const response = await api.get(`/abonnements/${id}/historique`)
  return response.data
}
export default {
  getAll,
  getById,
  getByAbonnement,
}
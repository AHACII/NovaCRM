import api from './api'

const getDashboard = async () => {
  const response = await api.get('/rapports/dashboard')
  return response.data
}

const getRevenusParMois = async () => {
  const response = await api.get('/rapports/revenus-par-mois')
  return response.data
}

const getAbonnementsParType = async () => {
  const response = await api.get('/rapports/abonnements-par-type')
  return response.data
}

const getRenouvellementsParMois = async () => {
  const response = await api.get('/rapports/renouvellements-par-mois')
  return response.data
}

const getModesPaiement = async () => {
  const response = await api.get('/rapports/modes-paiement')
  return response.data
}

export default {
  getDashboard,
  getRevenusParMois,
  getAbonnementsParType,
  getRenouvellementsParMois,
  getModesPaiement,
}
import api from './api'

const getDashboard = async () => {
  const response = await api.get('/rapports/dashboard')
  return response.data
}

const exportPdf = (type) => {
  return api.get(`/rapports/${type}/pdf`, {
    responseType: 'blob',
  })
}

const exportExcel = (type) => {
  return api.get(`/rapports/${type}/excel`, {
    responseType: 'blob',
  })
}

export default {
  getDashboard,
  exportPdf,
  exportExcel,
}
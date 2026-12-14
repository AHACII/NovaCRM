import { computed } from 'vue'

export function usePermissions() {

  const permissions = computed(() => {
    return JSON.parse(
      localStorage.getItem('permissions') || '[]'
    )
  })

  const hasPermission = (permission) => {
    return permissions.value.includes(permission)
  }

  return {
    permissions,
    hasPermission,
  }
}
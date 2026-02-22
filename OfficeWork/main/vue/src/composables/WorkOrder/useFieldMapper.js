import { reactive } from 'vue'

/**
 * useFieldMapper
 * @param {Object} model - reactive model
 * @param {Object} mappings - { localKey: { to: remoteKey, pick?: string } }
 *   - localKey: the field in your model
 *   - to: the backend field name
 *   - pick: if provided, it will take that property (ex: "id")
 */
export function useFieldMapper(model, mappings = {}) {
  function transform(payload) {
    const transformed = { ...payload }

    for (const [localKey, mapRule] of Object.entries(mappings)) {
      const { to, pick } = typeof mapRule === 'string'
        ? { to: mapRule }
        : mapRule

      if (localKey in transformed) {
        transformed[to] = pick
          ? transformed[localKey]?.[pick] ?? null
          : transformed[localKey]
        delete transformed[localKey]
      }
    }

    return transformed
  }

  return { transform }
}

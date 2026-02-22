import { watch, ref, nextTick } from 'vue';
import { debounce } from 'lodash';
import { useFieldMapper } from './useFieldMapper';
import store from '../../store';

function collectPaths(obj, prefix = '') {
  if (obj === null || obj === undefined) return [];
  if (typeof obj !== 'object') return [prefix];
  const keys = Object.keys(obj);
  if (keys.length === 0) return [prefix];
  const out = [];
  for (const k of keys) {
    const nextPrefix = prefix ? `${prefix}.${k}` : k;
    const v = obj[k];
    if (v !== null && typeof v === 'object') {
      out.push(...collectPaths(v, nextPrefix));
    } else {
      out.push(nextPrefix);
    }
  }
  return out;
}

function getByPath(obj, path) {
  const parts = path.split('.');
  let cur = obj;
  for (const p of parts) {
    if (cur == null) return undefined;
    if (Array.isArray(cur) && /^\d+$/.test(p)) cur = cur[Number(p)];
    else cur = cur[p];
  }
  return cur;
}

function buildNestedObject(changes) {
  const result = {};
  for (const [path, value] of Object.entries(changes)) {
    const parts = path.split('.');
    let current = result;
    for (let i = 0; i < parts.length - 1; i++) {
      const part = parts[i];
      current[part] = current[part] || {};
      current = current[part];
    }
    current[parts[parts.length - 1]] = value;
  }
  return result;
}

function setByPath(obj, path, value) {
  const parts = path.split('.');
  let cur = obj;
  for (let i = 0; i < parts.length - 1; i++) {
    const p = parts[i];
    if (cur == null) return;
    if (Array.isArray(cur) && /^\d+$/.test(p)) cur = cur[Number(p)];
    else cur = cur[p];
  }
  const last = parts[parts.length - 1];
  if (Array.isArray(cur) && /^\d+$/.test(last)) cur[Number(last)] = value;
  else cur[last] = value;
}


function matchesPath(path, key) {
  return path === key || path.startsWith(key + '.');
}

function resolveDelay(path, perPathDelay, defaultDelay) {
  if (perPathDelay[path] != null) return perPathDelay[path];
  const matchedKey = Object.keys(perPathDelay).find(key =>
    path.startsWith(key)
  );
  if (matchedKey) return perPathDelay[matchedKey];

  return defaultDelay;
}



export const useAutoSave = (model, saveFn, options = {}) => {
  const isSaving = ref(false);
  const isHydrating = options.isHydrating || ref(false); 
  const lastSaved = {};
  const validationErrors = ref({});
  const DEFAULT_DELAY = options.delay || 100;
  const perPathDelay = options.perPathDelay || {};
  const paths = collectPaths(model);
  const { transform } = useFieldMapper(model, options.mappings || {});
  const ignoreRevert = options.ignoreRevert || [];
  const {forceFull} = options
  paths.forEach(path => {
    lastSaved[path] = getByPath(model, path);
  });

  const changes = ref({});

 
  const debouncers = {};

  async function saveWithDelay(delay) {
    if (!debouncers[delay]) {
      debouncers[delay] = debounce(async () => {
        if (isHydrating.value || Object.keys(changes.value).length === 0) return;
        isSaving.value = true;
        validationErrors.value = {};
        try {
          const payload = buildNestedObject(changes.value);
          const mappedPayload = transform(payload);
          await saveFn(mappedPayload);
          Object.keys(changes.value).forEach(path => {
            lastSaved[path] = getByPath(model, path);
          });
          changes.value = {};
        } catch (err) {
          console.error('Auto-save failed:', err);
          if (err.response && (err.response.status === 422 || err.response.status === 403) && err.response?.data?.errors) {
            validationErrors.value = { ...err.response.data.errors };
            store.dispatch('notification/showErrorNotification', { message: err.response.data.message }, { root: true });
          }else{
            validationErrors.value = { general: [err.message || 'Auto-save failed'] };
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
          }
          Object.entries(changes.value).forEach(([path, value]) => {
            if (!ignoreRevert.some(key => matchesPath(path, key))) {
              setByPath(model, path, lastSaved[path]);
              delete changes.value[path];
            }
          });
        } finally {
          isSaving.value = false;
        }
      }, delay);
    }
    debouncers[delay]();
  }

watch(
  () => model,
  () => {
    if (isHydrating.value) return;

    const newChanges = {};
    paths.forEach(path => {
      const currentValue = getByPath(model, path);
      const lastValue = lastSaved[path];

      // ✅ Skip undefined completely
      if (currentValue === undefined) return;

      if (currentValue !== lastValue) {
        const forceField = forceFull?.find(f => path.startsWith(f));
        if (forceField) {
          const forceValue = model[forceField];
          // ✅ Skip if forced value is undefined
          if (forceValue !== undefined) {
            newChanges[forceField] = forceValue;
          }
        } else {
          newChanges[path] = currentValue;
        }
      }
    });

    const currentAllPaths = collectPaths(model);
    currentAllPaths.forEach(path => {
      if (!paths.includes(path)) {
        paths.push(path); 
        const currentValue = getByPath(model, path);

        // ✅ Skip undefined
        if (currentValue !== undefined) {
          newChanges[path] = currentValue;
        }
      }
    });

    if (Object.keys(newChanges).length > 0) {
      changes.value = { ...changes.value, ...newChanges };

      Object.keys(newChanges).forEach(path => {
        const delay = resolveDelay(path, perPathDelay, DEFAULT_DELAY);
        saveWithDelay(delay);
      });
    }
  },
  { deep: true }
);


  watch(isHydrating, async (hydrating) => {
    if (!hydrating) {
      await nextTick();
      paths.forEach(path => {
        lastSaved[path] = getByPath(model, path);
      });
      changes.value = {};
    }
  });

  return { isSaving, validationErrors };
};

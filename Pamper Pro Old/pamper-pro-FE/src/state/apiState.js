let inFlightCount = 0;
const tagToCount = new Map();
let nextId = 1;
const subscribers = new Set();
const controllerRegistry = new Map();

const notify = () => {
  subscribers.forEach(cb => {
    try {
      cb();
    } catch {}
  });
};

export const subscribeApiLoading = cb => {
  subscribers.add(cb);
  return () => subscribers.delete(cb);
};

export const getIsApiLoading = tag => {
  if (tag) return (tagToCount.get(tag) || 0) > 0;
  return inFlightCount > 0;
};

export const beginRequest = tag => {
  inFlightCount += 1;
  if (tag) tagToCount.set(tag, (tagToCount.get(tag) || 0) + 1);
  notify();
};

export const endRequest = tag => {
  inFlightCount = Math.max(0, inFlightCount - 1);
  if (tag) {
    const next = Math.max(0, (tagToCount.get(tag) || 0) - 1);
    if (next === 0) tagToCount.delete(tag);
    else tagToCount.set(tag, next);
  }
  notify();
};

export const createAbortable = () => {
  const id = nextId++;
  const controller = new AbortController();
  controllerRegistry.set(id, controller);
  return { id, controller };
};

export const finalizeAbortable = id => {
  controllerRegistry.delete(id);
};

export const abortAllRequests = () => {
  controllerRegistry.forEach(controller => {
    try {
      controller.abort();
    } catch {}
  });
  controllerRegistry.clear();
};

export const abortWhere = predicate => {
  controllerRegistry.forEach((controller, id) => {
    if (predicate(id)) {
      try {
        controller.abort();
      } catch {}
      controllerRegistry.delete(id);
    }
  });
};

export const abortByTag = tag => {
  abortWhere(id => {
    const controller = controllerRegistry.get(id);
    const config = controller?.signal?.__config;
    return config?.metadata?.__tag === tag;
  });
};

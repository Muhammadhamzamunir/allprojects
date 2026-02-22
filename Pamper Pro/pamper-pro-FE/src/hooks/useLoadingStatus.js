import { useSyncExternalStore, useMemo } from 'react';
import { getIsApiLoading, subscribeApiLoading } from '../state/apiState';

const useLoadingStatus = tag => {
  const getSnapshot = useMemo(() => () => getIsApiLoading(tag), [tag]);
  const isLoading = useSyncExternalStore(subscribeApiLoading, getSnapshot, getSnapshot);
  return { isLoading };
};

export default useLoadingStatus;

import { useCallback, useEffect, useRef, useState } from 'react';
import Persona from 'persona';

export default function usePersonaClient({ referenceId, onEvent, onComplete, onError } = {}) {
  const clientRef = useRef(null);
  const [ready, setReady] = useState(false);

  useEffect(() => {
    if (!referenceId) {
      clientRef.current = null;
      setReady(false);
      return undefined;
    }

    const templateId = import.meta.env.VITE_PERSONA_TEMPLATE_ID;
    const environmentId = import.meta.env.VITE_PERSONA_ENVIRONMENT_ID;

    if (!templateId || !environmentId) {
      console.error(
        'Persona environment variables are missing. Ensure VITE_PERSONA_TEMPLATE_ID and VITE_PERSONA_ENVIRONMENT_ID are set.'
      );
      return undefined;
    }

    const client = new Persona.Client({
      templateId,
      environmentId,
      referenceId,
      onReady: () => setReady(true),
      onEvent: (name, meta) => {
        onEvent?.(name, meta);
      },
      onComplete: payload => {
        onComplete?.(payload);
      },
      onCancel: payload => {
        console.info('Persona inquiry cancelled', payload?.inquiryId);
      },
      onError: error => {
        console.error('Persona client error', error);
        onError?.(error);
      },
    });

    clientRef.current = client;

    return () => {
      client.destroy?.();
      clientRef.current = null;
      setReady(false);
    };
  }, [referenceId, onEvent, onComplete, onError]);

  const open = useCallback(() => {
    if (!clientRef.current) {
      console.warn('Persona client is not ready yet.');
      return;
    }
    clientRef.current.open();
  }, []);

  const cancel = useCallback(() => {
    clientRef.current?.cancel?.(true);
  }, []);

  return { open, cancel, ready };
}

import { useMemo, useRef, useState } from 'react';
import { useSelector, useDispatch } from 'react-redux';
import Persona from 'persona';
import Button from '../modules/atoms/button';
import { selectCurrentUser, setUser } from '../store/slices/authSlice';
import { useRecordPersonaInquiryMutation } from '../store/api/personaApi';
import { useLazyGetCurrentUserManuallyQuery } from '../store/api/authApi';
import { toast } from 'sonner';
import Loader from '../modules/atoms/loader';

export default function PersonaVerification() {
  const dispatch = useDispatch();
  const user = useSelector(selectCurrentUser);
  const clientRef = useRef(null);
  const [recordPersonaInquiry] = useRecordPersonaInquiryMutation();
  const [getCurrentUserManually, { isLoading: isRefreshing }] = useLazyGetCurrentUserManuallyQuery();

  const referenceId = useMemo(() => {
    if (!user) return null;
    return user._id || null;
  }, [user]);

  const existingInquiryId = useMemo(() => {
    return user?.personaInquiryId || null;
  }, [user]);

  const inquiryStatus = useMemo(() => {
    return user?.personaStatus || null;
  }, [user]);

  // Determine action based on inquiry status and inquiryId
  const inquiryAction = useMemo(() => {
    // Check both personaInquiryId and personaStatus
    const hasInquiryId = !!existingInquiryId;
    const status = inquiryStatus?.toLowerCase();

    // No inquiryId exists - start new
    if (!hasInquiryId) {
      return 'start';
    }

    // Terminal states in DONE phase - need to start new (even if inquiryId exists)
    const terminalStatuses = ['completed', 'failed', 'expired', 'declined'];
    if (status && terminalStatuses.includes(status)) {
      return 'start';
    }

    // Post-inquiry statuses - show waiting/status
    const postInquiryStatuses = ['approved', 'needs review'];
    if (status && postInquiryStatuses.includes(status)) {
      return 'waiting';
    }

    // CREATED or PENDING phase - can resume
    // Also resume if status is null/undefined (inquiry exists but status not set yet)
    if (!status || status === 'created' || status === 'pending') {
      return 'resume';
    }

    // Default to resume if status is unknown but inquiryId exists
    return 'resume';
  }, [existingInquiryId, inquiryStatus]);

  const [statusMessage, setStatusMessage] = useState('');
  const [isLaunching, setIsLaunching] = useState(false);
  const [isCompleted, setIsCompleted] = useState(false);

  const handleReload = async () => {
    try {
      await getCurrentUserManually().unwrap();
      toast.success('User data refreshed');
    } catch (error) {
      console.error('Failed to refresh user data', error);
      toast.error('Failed to refresh user data');
    }
  };

  const handleVerifyClick = () => {
    if (!referenceId) {
      setStatusMessage('We could not determine your account. Please sign in again.');
      return;
    }

    // If action is 'waiting', don't proceed
    if (inquiryAction === 'waiting') {
      return;
    }

    setIsLaunching(true);
    
    if (inquiryAction === 'resume') {
      setStatusMessage('Resuming verification flow...');
    } else {
      setStatusMessage('Preparing verification flow...');
    }

    const templateId = import.meta.env.VITE_PERSONA_TEMPLATE_ID;
    const environmentId = import.meta.env.VITE_PERSONA_ENVIRONMENT_ID;

    // Build client config based on whether we're resuming or starting new
    const clientConfig = {
      referenceId,
      onReady: () => {
        console.log('Persona client ready');
        setStatusMessage(inquiryAction === 'resume' ? 'Resuming your verification...' : '');
        client.open();
      },
      onEvent: (name, meta) => {
        console.log('Persona event:', name, meta);
        if (name === 'start' && meta?.inquiryId) {
          if (inquiryAction === 'start') {
            // New inquiry - store inquiryId
            setStatusMessage('Verification started. Keep this tab open until you finish.');
            recordPersonaInquiry({
              userId: referenceId,
              inquiryId: meta.inquiryId,
            }).then(response => {
              console.log('Persona inquiry recorded', response);
              dispatch(setUser({ ...user, personaInquiryId: meta.inquiryId, personaStatus: 'pending' }));
            }).catch(error => {
              console.error('Failed to record Persona inquiry start', error);
            });
          } else if (inquiryAction === 'resume') {
            // Resuming inquiry
            setStatusMessage('Resuming your verification. Keep this tab open until you finish.');
          }
        }
      },
      onComplete: payload => {
        console.log('Persona complete:', payload.inquiryId, payload.status);
        setIsLaunching(false);
        setIsCompleted(true);
        setStatusMessage(`Verification submitted successfully! Processing...`);
        toast.success('Verification submitted successfully! Logout and login again to continue.');
        client.destroy?.();
        clientRef.current = null;
      },
      onCancel: payload => {
        console.info('Persona inquiry cancelled', payload?.inquiryId);
        setIsLaunching(false);
        setIsCompleted(false);
        setStatusMessage('Verification cancelled. You can try again or login.');
        client.destroy?.();
        clientRef.current = null;
      },
      onError: error => {
        console.error('Persona client error', error);
        setIsLaunching(false);
        setStatusMessage('Unable to launch verification. Please try again.');
        client.destroy?.();
        clientRef.current = null;
      },
    };

    // If resuming existing inquiry, only pass inquiryId (not templateId/environmentId)
    if (inquiryAction === 'resume' && existingInquiryId) {
      clientConfig.inquiryId = existingInquiryId;
    } else {
      // For new inquiries (including when starting fresh after terminal states), check templateId and environmentId are set
      if (!templateId || !environmentId) {
        console.error(
          'Persona environment variables are missing. Ensure VITE_PERSONA_TEMPLATE_ID and VITE_PERSONA_ENVIRONMENT_ID are set.'
        );
        setStatusMessage('Configuration error. Please contact support.');
        setIsLaunching(false);
        return;
      }
      clientConfig.templateId = templateId;
      clientConfig.environmentId = environmentId;
    }

    const client = new Persona.Client(clientConfig);

    clientRef.current = client;
  };

  return (
    <div className="min-h-[60vh] px-6 py-10 md:px-12 md:flex md:items-center md:justify-center">
      <div className="max-w-xl w-full">
        <div className="rounded-2xl bg-[#1f1f23] p-6 shadow-lg border border-white/10">
          <h2 className="text-2xl font-medium text-white mb-2">Complete Your Profile</h2>
          <p className="text-sm text-white/70 mb-6">
            Verify your identity to unlock bookings and build trust with clients. You&apos;ll need a
            government-issued ID and professional license.
          </p>

          {inquiryAction === 'waiting' && (
            <div className="mb-4 p-4 bg-blue-500/10 border border-blue-500/20 rounded-lg">
              <p className="text-sm text-blue-400 font-medium mb-1">
                Verification Status: {inquiryStatus === 'approved' ? 'Approved' : 'Needs Review'}
              </p>
              <p className="text-xs text-white/60">
                {inquiryStatus === 'approved'
                  ? 'Your verification has been approved. You can now access all features.'
                  : 'Your verification is under review. We will notify you once a decision is made.'}
              </p>
            </div>
          )}

          {statusMessage && <p className="text-sm text-blue-400 mb-4">{statusMessage}</p>}

          {(isCompleted || inquiryAction === 'waiting') ? (
            <div className="flex flex-col gap-3">
              <Button
                type="button"
                onClick={handleReload}
                disabled={isRefreshing}
                variant="tertiary"
                className="w-full"
              >
                {isRefreshing ? (
                  <>
                    <Loader size={18} color="#ffffff" />
                    <span className="ml-2">Refreshing...</span>
                  </>
                ) : (
                  'Check Status'
                )}
              </Button>
              <p className="text-xs text-white/60 text-center">
                {isCompleted
                  ? 'Verification submitted. Click "Check Status" to see if your verification has been processed.'
                  : inquiryStatus === 'approved'
                    ? 'Your verification has been approved. Click "Check Status" to refresh your access.'
                    : 'Your verification is under review. Click "Check Status" to check for updates.'}
              </p>
            </div>
          ) : (
            <Button
              type="button"
              onClick={handleVerifyClick}
              disabled={!referenceId || isLaunching}
              variant="tertiary"
            >
              {isLaunching
                ? inquiryAction === 'resume'
                  ? 'Resuming Persona…'
                  : 'Launching Persona…'
                : inquiryAction === 'resume'
                  ? 'Resume Verification'
                  : 'Start Verification'}
            </Button>
          )}
        </div>
      </div>
    </div>
  );
}

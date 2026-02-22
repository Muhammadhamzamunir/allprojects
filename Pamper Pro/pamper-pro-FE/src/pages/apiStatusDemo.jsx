import React, { useState } from 'react';
import Button from '../modules/atoms/button';
import useLoadingStatus from '../hooks/useLoadingStatus';
import {
  login,
  register,
  forgotPassword,
  getUser,
  getUserWork,
  submitExample,
} from '../apis/routes';
import { abortAllRequests } from '../state/apiState';

export default function ApiStatusDemo() {
  const { isLoading: isGlobalLoading } = useLoadingStatus();
  const { isLoading: loginLoading } = useLoadingStatus('login');
  const { isLoading: registerLoading } = useLoadingStatus('register');
  const { isLoading: forgotLoading } = useLoadingStatus('forgot');
  const { isLoading: getUserLoading } = useLoadingStatus('getUser');
  // Instance-specific tag example
  const { isLoading: user123WorkLoading } = useLoadingStatus('userWork:123');
  const { isLoading: submitFormLoading } = useLoadingStatus('submitExample');

  const doLogin = () => login({ email: 'a@b.com', password: '123456' });
  const doRegister = () => register({ email: 'x@y.com', password: '123456' });
  const doForgot = () => forgotPassword({ email: 'x@y.com' });

  // Read calls
  const [userId, setUserId] = useState('123');
  const fetchUser = () => getUser(userId);
  const fetchUserPendingWork = () =>
    getUserWork(userId, { params: { status: 'pending' }, metadata: { tag: `userWork:${userId}` } });

  // Form submit with headers + params
  const [note, setNote] = useState('Hello');
  const submitForm = () =>
    submitExample(
      { note },
      {
        params: { locale: 'en', source: 'demo' },
        headers: { 'X-Demo-Header': 'DemoValue' },
        // tag defaults to 'submitExample'; can override via metadata.tag
      }
    );

  return (
    <div className="p-6 space-y-6">
      <h1 className="text-2xl font-outfit">API Status Demo (via routes.js)</h1>

      <div className="p-4 border rounded-xl">
        <div className="mb-2 font-medium">Global Loading</div>
        <div className="text-sm">{isGlobalLoading ? 'Loading…' : 'Idle'}</div>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div className="p-4 border rounded-xl">
          <div className="mb-2 font-medium">Login</div>
          <div className="text-sm mb-3">{loginLoading ? 'Loading…' : 'Idle'}</div>
          <Button onClick={doLogin} disabled={loginLoading} className="h-10">
            Call Login
          </Button>
        </div>

        <div className="p-4 border rounded-xl">
          <div className="mb-2 font-medium">Register</div>
          <div className="text-sm mb-3">{registerLoading ? 'Loading…' : 'Idle'}</div>
          <Button onClick={doRegister} disabled={registerLoading} className="h-10">
            Call Register
          </Button>
        </div>

        <div className="p-4 border rounded-xl">
          <div className="mb-2 font-medium">Forgot Password</div>
          <div className="text-sm mb-3">{forgotLoading ? 'Loading…' : 'Idle'}</div>
          <Button onClick={doForgot} disabled={forgotLoading} className="h-10">
            Call Forgot
          </Button>
        </div>
      </div>

      {/* Read user and pending work */}
      <div className="p-4 border rounded-xl space-y-3">
        <div className="font-medium">User + Pending Work (with params and per-instance tag)</div>
        <div className="flex gap-3 items-center">
          <input
            className="border px-3 py-2 rounded-lg"
            value={userId}
            onChange={e => setUserId(e.target.value)}
            placeholder="User ID"
          />
          <Button onClick={fetchUser} disabled={getUserLoading} className="h-10">
            {getUserLoading ? 'Fetching User…' : 'Fetch User'}
          </Button>
          <Button onClick={fetchUserPendingWork} disabled={user123WorkLoading} className="h-10">
            {user123WorkLoading ? 'Fetching Pending Work…' : 'Fetch Pending Work'}
          </Button>
        </div>
        <div className="text-sm text-gray-600">User loading: {getUserLoading ? 'Yes' : 'No'}</div>
        <div className="text-sm text-gray-600">
          User {userId} work loading: {user123WorkLoading ? 'Yes' : 'No'}
        </div>
      </div>

      {/* Submit form with headers/params */}
      <div className="p-4 border rounded-xl space-y-3">
        <div className="font-medium">Submit Example (headers + params)</div>
        <div className="flex gap-3 items-center">
          <input
            className="border px-3 py-2 rounded-lg"
            value={note}
            onChange={e => setNote(e.target.value)}
            placeholder="Note"
          />
          <Button onClick={submitForm} disabled={submitFormLoading} className="h-10">
            {submitFormLoading ? 'Submitting…' : 'Submit'}
          </Button>
        </div>
      </div>

      <div>
        <Button onClick={abortAllRequests} className="h-10 bg-red-600! hover:bg-red-700!">
          Abort All
        </Button>
      </div>
    </div>
  );
}

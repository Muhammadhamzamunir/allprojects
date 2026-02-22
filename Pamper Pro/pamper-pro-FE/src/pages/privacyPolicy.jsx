import { useState, useEffect } from 'react';

export default function PrivacyPolicyPage() {
  const [activeTab, setActiveTab] = useState('client');

  useEffect(() => {
    // Get hash from URL or default to 'client'
    const hash = window.location.hash.slice(1);
    if (hash === 'client' || hash === 'professional') {
      setActiveTab(hash);
    } else {
      // If no hash or hash is not valid, set to client and update URL
      window.location.hash = '#client';
      setActiveTab('client');
    }
  }, []);

  useEffect(() => {
    const handleHashChange = () => {
      const hash = window.location.hash.slice(1) || 'client';
      if (hash === 'client' || hash === 'professional') {
        setActiveTab(hash);
      }
    };

    window.addEventListener('hashchange', handleHashChange);
    return () => window.removeEventListener('hashchange', handleHashChange);
  }, []);

  const handleTabClick = tab => {
    window.location.hash = `#${tab}`;
    setActiveTab(tab);
  };

  const clientContent = (
    <>
      <div className="space-y-6 font-outfit">
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium max-w-4xl">
          Welcome to PamperPro! Your privacy is our priority. This Privacy Policy explains how we
          collect, use, and protect your personal data when you use our services. We are committed
          to complying with the General Data Protection Regulation (GDPR) and Nigeria's NDPR
          (Nigeria Data Protection Regulation) to ensure your information is handled securely and
          transparently.
          <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
            By accessing or using PamperPro, you agree to this Privacy Policy.
          </p>
        </p>
      </div>

      <div className="space-y-10">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          1. Data We Collect
        </h2>

        <div className="space-y-8">
          <div>
            <h2 className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
              1.1. Data You Provide to Us
            </h2>
            <ul className="text-[#1C1C1C] text-lg leading-normal  font-medium space-y-2 ml-8 list-disc">
              <li>Personal details: Name, email address, phone number.</li>
              <li>Profile information: Profile photo, booking preferences, reviews.</li>
              <li>
                Payment information: Payment method details, securely processed via third-party
                providers.
              </li>
              <li>Communication: Messages sent to professionals or customer support.</li>
              <li>Content interactions: Comments, shares, feedback.</li>
            </ul>
          </div>

          <div>
            <h3 className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
              1.2. Data We Collect Automatically
            </h3>
            <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
              <li>Your IP address and device type.</li>
              <li>Browser type and language.</li>
              <li>Usage data: pages viewed, time spent, clicks.</li>
              <li>Location data (if enabled in your device).</li>
            </ul>
          </div>

          <p className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
            1.3. Cookies & Similar Technologies
          </p>
          <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
            To improve browsing experience and analyse traffic, we use cookies stored on your device
          </p>
        </div>
      </div>

      <div className="space-y-6">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          2. How We Use Your Data
        </h2>

        <div className="overflow-x-auto">
          <table className="w-full border-collapse">
            <thead>
              <tr>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-left font-bold text-lg text-[#1c1c1c]">
                  Purpose
                </th>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-center font-bold text-lg text-[#1c1c1c]">
                  Legal Basics
                </th>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-center font-bold text-lg text-[#1c1c1c]">
                  Description
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To provide services
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Performance of a contract
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Booking, managing profiles, and communication.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Customer support
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legitimate interests
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To assist you with inquiries or issues.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Marketing & updates
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">Consent</td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To send promotional content, or newsletters (with option to opt-out).
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Security & fraud prevention
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legitimate interests
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To ensure your account safety and prevent abuse.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legal compliance
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legal obligation
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To meet legal requirements (e.g., KYC processes).
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          3. Sharing Your Data
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We do not sell your data. We may share information with:
        </p>
        <ul className="ml-8 list-disc">
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Service providers:</span> Payment gateways, identity verification firms, and
            hosting providers.
          </li>
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Authorities:</span> If required by law or legal process.
          </li>
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Business partners:</span> For approved marketing campaigns, with your explicit
            consent
          </li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We ensure appropriate safeguards are in place, especially when transferring data outside
          Nigeria or the EU
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">4. Your Right</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">You have the right to:</p>
        <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
          <li>Access your personal data.</li>
          <li>Correct inaccurate or incomplete data.</li>
          <li>Delete your data ("Right to be Forgotten").</li>
          <li>Restrict or object to processing.</li>
          <li>Request data portability (receiving your data in a structured format).</li>
          <li>Withdraw consent whenever you choose.</li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          To exercise your rights, contact us at{' '}
          <span className="font-bold">legal@pamperpro.eu</span>
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">5. Data Security</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We deploy security measures such as SSL encryption, secure servers, and access controls to
          prevent unauthorized access or data breaches
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          6. Cookies & Tracking
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We use cookies to enhance functionality and analyse site traffic. You can disable cookies
          via your browser settings, but some features might be affected.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">7. Data Retention</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          Your data is kept only as long as needed to:
        </p>
        <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
          <li>Provide services.</li>
          <li>Meet legal obligations.</li>
          <li>Resolve disputes.</li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          You can request data deletion or updates at any time via contact.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          8. Changes to This Policy
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          This policy may be updated periodically. We will notify you of significant changes by
          posting the new policy on this page.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">9. Contact Us</h2>
        <p className="text-[#000000] font-outfit text-lg leading-normal font-medium">
          For questions, concerns, or to exercise your data rights, contact us at{' '}
          <span className="font-bold">legal@pamperpro.eu</span>
        </p>
      </div>
    </>
  );

  const professionalContent = (
    <>
      <div className="space-y-6 font-outfit">
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium max-w-4xl">
          Welcome to PamperPro! Protecting your privacy and personal data is our priority. This
          Privacy Policy explains how we collect, use, and safeguard your information when you
          register and operate as a professional on our platform. We adhere to the General Data
          Protection Regulation (GDPR) and Nigeria's NDPR (Nigeria Data Protection Regulation) to
          ensure your data is handled responsibly.
          <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
            By using PamperPro as a professional, you agree to this policy.
          </p>
        </p>
      </div>

      <div className="space-y-10">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          1. Data We Collect
        </h2>

        <div className="space-y-8">
          <div>
            <h2 className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
              1.1. Data You Provide to Us
            </h2>
            <ul className="text-[#1C1C1C] text-lg leading-normal  font-medium space-y-2 ml-8 list-disc">
              <li>Personal details: Name, phone number, email address.</li>
              <li>Business info: Business name, location, qualifications, certifications.</li>
              <li>Identity verification: ID documents (for KYC purposes).</li>
              <li>Banking details: For payouts and transactions.</li>
              <li>
                Profile & service info: Service listings, pricing, portfolios, promotional info.
              </li>
              <li>Messages & reviews: Communications with clients and feedback.</li>
            </ul>
          </div>

          <div>
            <h3 className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
              1.2. Data We Collect Automatically
            </h3>
            <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
              <li>IP address and device information.</li>
              <li>Browser type, language, operating system.</li>
              <li>Usage data: pages viewed, booking activity, interactions.</li>
            </ul>
          </div>

          <p className="font-bold text-[#1C1C1C] text-lg leading-normal mb-2">
            1.3. Cookies & Tracking
          </p>
          <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
            To monitor platform activity, improve features, and support analytics.
          </p>
        </div>
      </div>

      <div className="space-y-6">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          2. How We Use Your Data
        </h2>

        <div className="overflow-x-auto">
          <table className="w-full border-collapse">
            <thead>
              <tr>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-left font-bold text-lg text-[#1c1c1c]">
                  Purpose
                </th>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-center font-bold text-lg text-[#1c1c1c]">
                  Legal Basics
                </th>
                <th className="border border-black bg-[#D9D9D9] px-4 py-3 text-center font-bold text-lg text-[#1c1c1c]">
                  Description
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  KYC and verification
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legal obligation
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To verify your identity for professional registration.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Providing the platform
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Performance of a contract
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To facilitate bookings, profile management, and communication.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Payments & Transactions
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Performance of a contract
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To process payouts, calculate commissions, and manage invoices.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Support & communication
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legitimate interests
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To assist with inquiries, booking management, and notifications.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Marketing & Promotions
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">Consent</td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To promote features, offers, or platform updates (if consent given).
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Security & Fraud Prevention
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legitimate interests
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To prevent misuse, fraud, and unauthorized activities.
                </td>
              </tr>
              <tr>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legal compliance
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  Legal obligation
                </td>
                <td className="border border-black px-4 py-3 text-[#1c1c1c] text-lg">
                  To comply with applicable laws and regulations.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          3. Sharing Your Data
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We do not sell your personal data. However, we may share your information with:
        </p>
        <ul className="ml-8 list-disc">
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Third-party service providers:</span> Payment processors, KYC verification
            agencies, hosting providers.
          </li>
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Government or legal authorities:</span> When required by law or legal process.
          </li>
          <li className="text-[#1C1C1C] text-lg leading-normal font-medium">
            <span>Business associates:</span> If you agree, for collaboration or marketing purposes.
          </li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          All data transfers outside Nigeria or the EEA are protected with legal safeguards.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">4. Your Right</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          Under GDPR and NDPR, you have rights regarding your personal data:
        </p>
        <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
          <li>Access: To see what data we hold about you.</li>
          <li>Correction: To update inaccurate or incomplete data.</li>
          <li>Erasure: To delete your data ('right to be forgotten').</li>
          <li>Restrictions: To limit how we process your data.</li>
          <li>Data portability: To receive your data in a structured, machine-readable format.</li>
          <li>Objection: To processing, particularly for direct marketing.</li>
          <li>Withdraw consent: To stop certain data uses whenever you like.</li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          To exercise your rights, contact us at{' '}
          <span className="font-bold">legal@pamperpro.eu</span>
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">5. Data Security</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We deploy security measures such as SSL encryption, secure servers, and access controls to
          prevent unauthorized access or data breaches
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          6. Cookies & Tracking Technologies
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We use cookies and similar tools to analyze site traffic, improve platform features, and
          personalize your experience. You can disable cookies at any time via browser settings.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">7. Data Retention</h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We keep your data only as long as necessary for your account and platform needs, or as
          required by law:
        </p>
        <ul className="text-[#1C1C1C] text-lg leading-normal font-medium space-y-2 ml-8 list-disc">
          <li>Profile and verification data are retained until you delete your account.</li>
          <li>Transaction records are kept for a specify period, e.g., 5 years.</li>
        </ul>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          You can request deletion or data updates at any time.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">
          8. Changes to This Privacy Policy
        </h2>
        <p className="text-[#1C1C1C] text-lg leading-normal font-medium">
          We may update this policy periodically. We'll notify you of material updates by posting
          the new version on this page and updating the 'Effective Date'.
        </p>
      </div>

      <div className="space-y-4">
        <h2 className="font-medium text-[#1c1c1c] text-[36px] leading-normal">9. Contact Us</h2>
        <p className="text-[#000000] font-outfit text-lg leading-normal font-medium">
          For questions, concerns, or to exercise your data rights, contact us at{' '}
          <span className="font-bold">legal@pamperpro.eu</span>
        </p>
      </div>
    </>
  );

  return (
    <div className="mt-[calc(50px+2rem)] bg-white">
      <div className="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="flex flex-col lg:flex-row gap-8 lg:gap-10">
          <div className="w-full lg:w-[249px] shrink-0 ">
            <div className="bg-[#F9F9F9]! rounded-[20px] p-5 ">
              <div className="flex flex-col gap-[20px]">
                <button
                  onClick={() => handleTabClick('client')}
                  className={`w-full text-left px-[15px] cursor-pointer py-[10px] rounded-[10px] font-outfit text-base leading-[1.26] transition-colors ${
                    activeTab === 'client'
                      ? 'bg-[#EDEDED] text-[#AD971F]'
                      : ' text-[#888888] hover:bg-[#EDEDED]'
                  }`}
                >
                  Clients
                </button>
                <button
                  onClick={() => handleTabClick('professional')}
                  className={`w-full text-left px-[15px] cursor-pointer py-[10px] rounded-[10px] font-outfit text-base leading-[1.26] transition-colors ${
                    activeTab === 'professional'
                      ? 'bg-[#EDEDED] text-[#AD971F]'
                      : 'text-[#888888] hover:bg-[#EDEDED]'
                  }`}
                >
                  Professionals
                </button>
              </div>
            </div>
          </div>

          <div className="flex-1 min-w-0">
            <h1 className="font-outfit font-normal text-[#1c1c1c] text-3xl sm:text-4xl lg:text-5xl tracking-[-2px] leading-tight mb-8">
              {activeTab === 'client'
                ? 'Data Privacy for Clients'
                : 'Data Privacy for Professionals'}
            </h1>

            <div className="bg-[#F3F3F3] rounded-[28px] p-6 sm:p-8 lg:p-10 space-y-10">
              {activeTab === 'client' ? clientContent : professionalContent}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

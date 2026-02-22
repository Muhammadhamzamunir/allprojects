import React from 'react';

const BankAccountCard = ({ accountData }) => {
  const getBankDisplayName = bankName => {
    if (!bankName) return 'BANK';
    // For "STRIPE TEST BANK" -> "STBANK" or similar
    const words = bankName.split(' ').filter(w => w.length > 0);
    if (words.length >= 2) {
      // Take first 2-3 letters from first word and first letter from others
      const firstPart = words[0].substring(0, 2).toUpperCase();
      const rest = words
        .slice(1)
        .map(w => w[0])
        .join('')
        .toUpperCase();
      return (firstPart + rest).substring(0, 6);
    }
    return bankName.substring(0, 6).toUpperCase();
  };

  const maskAccountNumber = last4 => {
    if (!last4) return '**** **** **** ****';
    return `**** **** **** ${last4}`;
  };

  return (
    <div className="bg-white rounded-2xl p-3">
      <div className="flex items-center gap-4 p-3 py-2 border border-[#E6EDED] rounded-xl">
        <div className="w-12 h-8 bg-[#DE4A09] rounded  flex items-center justify-center shrink-0">
          <span className="text-white font-bold text-sm leading-tight text-center px-1">
            {getBankDisplayName(accountData.bankName)}
          </span>
        </div>
        <div className="flex-1 flex items-center justify-between gap-4">
          <div className="flex-1 flex items-center gap-20">
            <p className="text-base font-medium text-[#1C1C1C] mb-1 font-outfit">
              {accountData.accountHolderName || 'Account Holder'}
            </p>
            <p className="text-sm text-[#6F6F6F] font-outfit">
              {maskAccountNumber(accountData.bankAccountLast4)}
            </p>
          </div>

          <div className="flex items-center gap-2">
            <div className="w-2 h-2 rounded-full bg-[#2CA860]"></div>
            <span className="text-sm font-normal text-black font-outfit">Active</span>
          </div>
        </div>
      </div>
    </div>
  );
};

export default BankAccountCard;

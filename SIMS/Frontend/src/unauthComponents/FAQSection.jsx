import React, { useState } from 'react';
import { ChevronDown, ChevronUp, MessageCircle } from 'lucide-react';

const FAQSection = () => {
  const faqs = [
    { 
      question: 'How do I sign up for the IMS?', 
      answer: 'Signing up is simple! Click the "Get Started" button at the top of the page, fill out the registration form with your details, and you\'ll have access to your dashboard immediately. The whole process takes less than 2 minutes.'
    },
    { 
      question: 'Can I upgrade my plan later?', 
      answer: 'Absolutely! You can upgrade, downgrade, or change your plan at any time from your account settings. Changes take effect immediately, and billing is adjusted on a prorated basis.'
    },
    { 
      question: 'Is there a free trial available?', 
      answer: 'Yes, we offer a 14-day free trial with full access to all features. No credit card is required to start your trial, and you\'ll receive a reminder before the trial period ends.'
    },
    { 
      question: 'How can I contact customer support?', 
      answer: 'Our support team is available 24/7 via live chat on our website, email at support@inventoryms.com, or by phone at 1-800-INVENTORY. We typically respond to all inquiries within 2 hours.'
    },
    {
      question: 'Is my data secure with your platform?',
      answer: 'Yes, we take security very seriously. All data is encrypted both in transit and at rest. We use industry-leading security practices, regular security audits, and comply with major data protection regulations including GDPR and CCPA.'
    },
    {
      question: 'Can I integrate the system with my existing tools?',
      answer: 'Our IMS integrates seamlessly with most popular e-commerce platforms, accounting software, and shipping solutions. We offer pre-built integrations for Shopify, WooCommerce, QuickBooks, Xero, and many more. Custom API access is available on Business and Enterprise plans.'
    }
  ];

  const [openIndex, setOpenIndex] = useState(null);

  const toggleFAQ = (index) => {
    setOpenIndex(openIndex === index ? null : index);
  };

  return (
    <section id="faq" className="py-24 bg-gray-50">
      <div className="container mx-auto px-6">
        <div className="max-w-3xl mx-auto text-center mb-16">
          <span className="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-800 font-medium text-sm mb-4">
            FAQ
          </span>
          <h2 className="text-4xl md:text-5xl font-bold mb-6 text-gray-900">
            Frequently Asked Questions
          </h2>
          <p className="text-lg text-gray-600">
            Find answers to common questions about our inventory management system.
          </p>
        </div>

        <div className="max-w-4xl mx-auto">
          <div className="space-y-4">
            {faqs.map((faq, index) => (
              <div 
                key={index}
                className={`border border-gray-200 rounded-xl overflow-hidden transition-all duration-300 ${
                  openIndex === index ? 'shadow-2xl bg-white' : 'bg-white hover:shadow-md'
                }`}
              >
                <button
                  className="flex justify-between items-center w-full p-6 text-left"
                  onClick={() => toggleFAQ(index)}
                  aria-expanded={openIndex === index}
                  aria-controls={`faq-answer-${index}`}
                >
                  <h3 className="text-xl font-semibold text-gray-900">{faq.question}</h3>
                  <div className="text-blue-600 bg-blue-50 p-2 rounded-full transition-transform duration-300">
                    {openIndex === index ? <ChevronUp size={20} /> : <ChevronDown size={20} />}
                  </div>
                </button>

                <div
                  id={`faq-answer-${index}`}
                  className={`overflow-hidden transition-all duration-300 ${
                    openIndex === index ? 'max-h-96' : 'max-h-0'
                  }`}
                >
                  <div className="p-6 pt-0 text-gray-600 border-t border-gray-100">
                    <p>{faq.answer}</p>
                  </div>
                </div>
              </div>
            ))}
          </div>

          <div className="mt-16 flex flex-col sm:flex-row items-center justify-center bg-blue-50 p-8 rounded-2xl">
            <div className="mb-6 sm:mb-0 sm:mr-8">
              <div className="bg-blue-600 text-white p-4 rounded-full inline-flex">
                <MessageCircle size={24} />
              </div>
            </div>
            <div className="text-center sm:text-left sm:flex-1">
              <h3 className="text-xl font-semibold mb-2">Still have questions?</h3>
              <p className="text-gray-600 mb-4">Can't find the answer you're looking for? Our support team is here to help.</p>
            </div>
            <button className="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
              Contact Support
            </button>
          </div>
        </div>
      </div>
    </section>
  );
};

export default FAQSection;

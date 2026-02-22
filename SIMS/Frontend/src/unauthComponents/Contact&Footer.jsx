import React, { useState } from 'react';
import { Mail, Phone, MapPin, Clock, Send, Instagram, Twitter, Linkedin, Facebook } from 'lucide-react';
import emailjs from '@emailjs/browser';
import { toast } from 'react-toastify';

const ContactSection = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    subject: '',
    message: ''
  });

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = (e) => {
    e.preventDefault();

    emailjs.send(
      "service_89nz8ul",          // your service ID
      "template_m9j868l",         // your template ID
      formData,
      "f8AKZ7VheUhKw40kQ"  // your public key
    )
    .then(() => {
      toast.success("Message sent successfully 🎉");
      setFormData({ name: '', email: '', subject: '', message: '' }); // reset form
    })
    .catch((err) => {
      console.error("EmailJS Error:", err);
      toast.error("Failed to send message, please try again.");
    });
  };

  return (
    <section id="contact" className="bg-gradient-to-b from-gray-900 to-blue-900 text-white py-24 relative overflow-hidden">
      {/* Background decorative elements */}
      <div className="absolute inset-0 overflow-hidden opacity-5">
        <div className="absolute -right-40 top-40 w-80 h-80 rounded-full bg-blue-400 blur-3xl"></div>
        <div className="absolute -left-20 bottom-40 w-72 h-72 rounded-full bg-purple-500 blur-3xl"></div>
      </div>
      
      <div className="container mx-auto px-6 relative z-10">
        <div className="max-w-3xl mx-auto text-center mb-16">
          <span className="inline-block px-4 py-2 rounded-full bg-blue-800 bg-opacity-50 text-blue-200 font-medium text-sm mb-4">
            Get In Touch
          </span>
          <h2 className="text-4xl md:text-5xl font-bold mb-6">Contact Us</h2>
          <p className="text-blue-200 text-lg">
            Have questions about our inventory management system? We're here to help. Reach out to our team.
          </p>
        </div>
        
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          {/* Contact Info Cards */}
          <div className="bg-gray-800 bg-opacity-50 backdrop-blur-sm p-8 rounded-xl border border-gray-700 hover:border-blue-500 transition-all flex flex-col items-center text-center">
            <div className="bg-blue-700 p-4 rounded-full mb-6">
              <Mail size={24} />
            </div>
            <h3 className="text-xl font-bold mb-4">Email Us</h3>
            <p className="text-blue-200 mb-4">We'll respond to your inquiry within 24 hours</p>
            <a href="mailto:iumarshoukat46@gmail.com" className="text-white font-medium hover:text-blue-300 transition-colors">
              umarshoukat46@gmail.com
            </a>
          </div>
          
          <div className="bg-gray-800 bg-opacity-50 backdrop-blur-sm p-8 rounded-xl border border-gray-700 hover:border-blue-500 transition-all flex flex-col items-center text-center">
            <div className="bg-blue-700 p-4 rounded-full mb-6">
              <Phone size={24} />
            </div>
            <h3 className="text-xl font-bold mb-4">Call Us</h3>
            <p className="text-blue-200 mb-4">Available Monday through Friday, 9am-5pm EST</p>
            <a href="tel:+61467336134" className="text-white font-medium hover:text-blue-300 transition-colors">
              +61 467336134
            </a>
          </div>
          
          <div className="bg-gray-800 bg-opacity-50 backdrop-blur-sm p-8 rounded-xl border border-gray-700 hover:border-blue-500 transition-all flex flex-col items-center text-center">
            <div className="bg-blue-700 p-4 rounded-full mb-6">
              <MapPin size={24} />
            </div>
            <h3 className="text-xl font-bold mb-4">Visit Us</h3>
            <p className="text-blue-200 mb-4">Stop by our headquarters during business hours</p>
            <p className="text-white">1 Whyalla St</p>
            <p className="text-white">Willetton</p>
            <p className="text-white">1 Whyalla St, WA 6155</p>
            <div className="flex items-center mt-4 text-blue-300">
              <Clock size={16} className="mr-2" />
              <p className="text-sm">9:00 AM - 5:00 PM</p>
            </div>
          </div>
        </div>
        
        {/* Contact Form */}
        <div className="mt-16 bg-gray-800 bg-opacity-40 backdrop-blur-sm rounded-2xl border border-gray-700 p-8 max-w-4xl mx-auto">
          <h3 className="text-2xl font-bold mb-6 text-center">Send us a Message</h3>
          <form className="grid grid-cols-1 md:grid-cols-2 gap-6" onSubmit={handleSubmit}>
            <div>
              <label className="block text-blue-200 mb-2 text-sm">Full Name</label>
              <input 
                type="text"
                name="name"
                value={formData.name}
                onChange={handleChange}
                className="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Enter your name"
                required
              />
            </div>
            
            <div>
              <label className="block text-blue-200 mb-2 text-sm">Email Address</label>
              <input 
                type="email"
                name="email"
                value={formData.email}
                onChange={handleChange}
                className="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Enter your email"
                required
              />
            </div>
            
            <div className="md:col-span-2">
              <label className="block text-blue-200 mb-2 text-sm">Subject</label>
              <input 
                type="text"
                name="subject"
                value={formData.subject}
                onChange={handleChange}
                className="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="What's this about?"
                required
              />
            </div>
            
            <div className="md:col-span-2">
              <label className="block text-blue-200 mb-2 text-sm">Message</label>
              <textarea 
                name="message"
                value={formData.message}
                onChange={handleChange}
                className="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent h-32"
                placeholder="Tell us how we can help"
                required
              ></textarea>
            </div>
            
            <div className="md:col-span-2">
              <button type="submit" className="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-all flex items-center justify-center">
                Send Message
                <Send size={16} className="ml-2" />
              </button>
            </div>
          </form>
        </div>
      </div>
      
      {/* Footer */}
      <footer className="mt-24 border-t border-gray-700 pt-12 relative z-10">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <div>
              <h3 className="text-xl font-bold mb-4">StockFlow</h3>
              <p className="text-blue-200 mb-4">Streamline your inventory management with our powerful and intuitive system.</p>
              <div className="flex space-x-4 mt-6">
                <a href="#" className="bg-gray-700 p-2 rounded-full hover:bg-blue-600 transition-colors">
                  <Facebook size={20} />
                </a>
                <a href="#" className="bg-gray-700 p-2 rounded-full hover:bg-blue-600 transition-colors">
                  <Twitter size={20} />
                </a>
                <a href="#" className="bg-gray-700 p-2 rounded-full hover:bg-blue-600 transition-colors">
                  <Linkedin size={20} />
                </a>
                <a href="#" className="bg-gray-700 p-2 rounded-full hover:bg-blue-600 transition-colors">
                  <Instagram size={20} />
                </a>
              </div>
            </div>
            
            <div>
              <h4 className="font-bold mb-4">Company</h4>
              <ul className="space-y-2">
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">About</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Careers</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Press</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Blog</a></li>
              </ul>
            </div>
            
            <div>
              <h4 className="font-bold mb-4">Resources</h4>
              <ul className="space-y-2">
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Documentation</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Help Center</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">API Reference</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Community</a></li>
              </ul>
            </div>
            
            <div>
              <h4 className="font-bold mb-4">Legal</h4>
              <ul className="space-y-2">
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Privacy Policy</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Terms of Service</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">Cookie Policy</a></li>
                <li><a href="#" className="text-blue-200 hover:text-white transition-colors">GDPR Compliance</a></li>
              </ul>
            </div>
          </div>
          
          <div className="py-6 border-t border-gray-700 flex flex-col md:flex-row justify-between items-center">
            <p className="text-blue-200 text-sm mb-4 md:mb-0">&copy; 2025 StockFlow. All rights reserved.</p>
            <p className="text-blue-200 text-sm">Designed with ♥ for inventory managers everywhere</p>
          </div>
        </div>
      </footer>
    </section>
  );
};

export default ContactSection;

import React, { useState } from 'react';
import Slider from 'react-slick';
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import { Star, ChevronLeft, ChevronRight, Quote } from 'lucide-react';

const testimonialData = [
  {
    text: "Using this IMS has revolutionized our inventory management process. Highly recommended!",
    author: "John Doe",
    position: "CEO of XYZ Corp",
    rating: 5,
    image: "https://randomuser.me/api/portraits/men/32.jpg"
  },
  {
    text: "Great product with excellent customer service. It's a must-have for any business looking to streamline operations.",
    author: "David Wilson",
    position: "Small Business Owner",
    rating: 5,
    image: "https://randomuser.me/api/portraits/men/78.jpg"
  },
  {
    text: "Incredible features and outstanding support. We're thrilled with the results.",
    author: "Jane Smith",
    position: "Operations Manager",
    rating: 5,
    image: "https://randomuser.me/api/portraits/women/44.jpg"
  },
  {
    text: "Efficient and user-friendly interface. It has made inventory tracking a breeze!",
    author: "Michael Johnson",
    position: "Warehouse Manager",
    rating: 4,
    image: "https://randomuser.me/api/portraits/men/56.jpg"
  },
  {
    text: "The IMS helped us optimize stock levels and reduce wastage. A game-changer for our business!",
    author: "Emily Davis",
    position: "Supply Chain Analyst",
    rating: 5,
    image: "https://randomuser.me/api/portraits/women/65.jpg"
  },
  
];

const Testimonials = () => {
  const [sliderRef, setSliderRef] = useState(null);

  const settings = {
    dots: false,
    infinite: true,
    speed: 500,
    slidesToShow: 2,
    slidesToScroll: 1,
    arrows: false,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  };

  const renderStars = (rating) => {
    return Array(5).fill(0).map((_, index) => (
      <Star 
        key={index} 
        size={18} 
        className={`${index < rating ? 'text-yellow-400 fill-yellow-400' : 'text-gray-300'}`} 
      />
    ));
  };

  return (
    <section className="py-24 bg-gradient-to-b from-white to-blue-50">
      <div className="container mx-auto px-6">
        <div className="max-w-3xl mx-auto text-center mb-16">
          <span className="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-800 font-medium text-sm mb-4">
            Testimonials
          </span>
          <h2 className="text-4xl md:text-5xl font-bold mb-6 text-gray-900">
            What Our Clients Say
          </h2>
          <p className="text-lg text-gray-600">
            Don't just take our word for it. Here's what our clients have to say about their experience with our inventory management system.
          </p>
        </div>

        <div className="relative">
          <Slider ref={setSliderRef} {...settings} className="testimonial-slider">
            {testimonialData.map((testimonial, index) => (
              <div key={index} className="px-4 py-2">
                <div className="bg-white rounded-xl shadow-lg p-8 h-full border border-gray-100 hover:shadow-xl transition-all duration-300 flex flex-col">
                  <div className="mb-6 flex">
                    {renderStars(testimonial.rating)}
                  </div>
                  
                  <div className="relative mb-8 flex-grow">
                    <Quote size={42} className="absolute -top-6 -left-6 text-blue-100" />
                    <p className="text-gray-700 text-lg relative z-10">
                      "{testimonial.text}"
                    </p>
                  </div>
                  
                  <div className="flex items-center mt-auto">
                    <div className="mr-4">
                      <img 
                        src={testimonial.image} 
                        alt={testimonial.author} 
                        className="w-12 h-12 rounded-full object-cover border-2 border-blue-100"
                      />
                    </div>
                    <div>
                      <h4 className="font-bold text-gray-900">{testimonial.author}</h4>
                      <p className="text-gray-500 text-sm">{testimonial.position}</p>
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </Slider>

          {/* Custom navigation buttons */}
          <div className="flex justify-center mt-12 gap-4">
            <button 
              onClick={() => sliderRef?.slickPrev()} 
              className="bg-white p-3 rounded-full shadow-md hover:bg-blue-50 transition-colors duration-300"
              aria-label="Previous testimonial"
            >
              <ChevronLeft size={24} className="text-blue-600" />
            </button>
            <button 
              onClick={() => sliderRef?.slickNext()} 
              className="bg-white p-3 rounded-full shadow-md hover:bg-blue-50 transition-colors duration-300"
              aria-label="Next testimonial"
            >
              <ChevronRight size={24} className="text-blue-600" />
            </button>
          </div>
        </div>

        <div className="mt-16 text-center">
          <a href="#" className="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Read more customer stories
            <ChevronRight size={16} className="ml-1" />
          </a>
        </div>
      </div>
    </section>
  );
};

export default Testimonials;
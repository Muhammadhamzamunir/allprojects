import React from 'react';
import Button from '../Components/Button';
import Masonry, { ResponsiveMasonry } from "react-responsive-masonry";
import contact_bg from "../assets/images/contact-bg.png"
export default function ContactUs() {
    const photos = [
        { src: "https://source.unsplash.com/1024x728/?building" },
        { src: "https://source.unsplash.com/1024x1768/?Mall" },
        { src: "https://source.unsplash.com/800x768/?Building" },
        { src: "https://source.unsplash.com/800x508/?Buildings" },
    ];

    return (
        <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0 " style={{
            backgroundImage: ` url(${contact_bg})`,
            backgroundPosition: 'center',
            backgroundSize: 'cover', backgroundAttachment: "fixed"
        }}>
            <div className="md:w-3/4 sm:w-full px-6 md:px-0 flex flex-col-reverse md:flex-row">
                <div className='min-h-[90vh] md:w-2/4 p-6'>
                    <h1 className='font-audiowide text-3xl pb-6'>Contact Us</h1>
                    <p className='font-light leading-loose tracking-wider'>
                        Got a project on your mind?<br />
                        or<br />
                        Looking for the opportunity to work at Alpine Architect?
                        <br />
                        Let’s discuss in detail.
                    </p>
                    <form className="contact-form mt-4">
                        <div className="form-group mb-3">
                            <input type="text" id="name" placeholder="Name" required />
                        </div>
                        <div className="form-group mb-3">
                            <input type="tel" id="phone" placeholder="Phone number" required />
                        </div>
                        <div className="form-group mb-3">
                            <input type="email" id="email" placeholder="Email" required />
                        </div>
                        <div className="form-group mb-3">
                            <textarea id="message" placeholder="Message" required></textarea>
                        </div>
                        <div className="mt-5">
                            <Button text={"Submit"} />
                        </div>
                    </form>
                </div>
                <div className='p-3 md:basis-1/2'>
                    <ResponsiveMasonry columnsCountBreakPoints={{ 350: 2, 750: 2, 900: 2 }}>
                        <Masonry gutter='20px'>
                            {photos.map((photo, index) => (
                                <img
                                    src={photo.src}
                                    alt={`Image ${index + 1}`}
                                    key={index}
                                    style={{ width: "100%", display: "block", cursor: "pointer" }}
                                />
                            ))}
                        </Masonry>
                    </ResponsiveMasonry>
                </div>
            </div>
        </div>
    );
}

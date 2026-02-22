import React,{useEffect,useState} from "react";
import Button from "../Components/Button";
import Masonry, { ResponsiveMasonry } from "react-responsive-masonry";
import contact_bg from "../assets/images/contact-bg.png";
import GalleryPageIMG1 from "../assets/images/GalleryPageIMG1.png";
import GalleryPageIMG2 from "../assets/images/GalleryPageIMG2.png";
import GalleryPageIMG3 from "../assets/images/GalleryPageIMG3.png";
import GalleryPageIMG4 from "../assets/images/GalleryPageIMG4.png";
import GalleryPageIMG5 from "../assets/images/GalleryPageIMG5.png";
import GalleryPageIMG6 from "../assets/images/GalleryPageIMG6.png";
import GalleryPageIMG7 from "../assets/images/GalleryPageIMG7.png";

export default function ContactUs() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
    useEffect(() => {
        handleUpArrowClick();
    })
    const photos = [
        { src: "https://source.unsplash.com/800x768/?home" },
        { src: "https://source.unsplash.com/800x508/?wall" },
        { src: "https://source.unsplash.com/800x768/?Building" },
        { src: "https://source.unsplash.com/800x508/?mall" },
        { src: "https://source.unsplash.com/800x768/?hall" },
        { src: "https://source.unsplash.com/800x508/?Buildings" },
        { src: "https://source.unsplash.com/800x768/?mall" },
        { src: "https://source.unsplash.com/800x508/?home" },
    ];

    return (
        <>
            <style>
                {`
                    @keyframes scroll-horizontal {
                        from {
                            transform: translateX(0);
                        }
                        to {
                            transform: translateX(-50%);
                        }
                    }

                    .scrolling-images-horizontal {
                        animation: scroll-horizontal 20s linear infinite;
                    }

                    .scrolling-images-opposite-horizontal {
                        animation: scroll-opposite-horizontal 20s linear infinite;
                    }

                    @keyframes scroll-opposite-horizontal {
                        from {
                            transform: translateX(0);
                        }
                        to {
                            transform: translateX(50%);
                        }
                    }
                `}
            </style>
            <div className="w-full lg:hidden">
                <div className=" flex flex-col h-[300px]    relative overflow-x-auto no-scrollbar">
                    <div className="flex flex-row gap-3 scrolling-images-opposite-horizontal">
                        <div className="h-[130px] w-[90px]">
                            <img
                                src={GalleryPageIMG1}
                                alt=""
                                className="w-full h-full mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG2}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG2}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG2}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                    </div>

                    <div className="flex flex-row gap-3 mb-2 scrolling-images-horizontal  ">
                        <div className="">
                            <img
                                src={GalleryPageIMG1}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG2}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG2}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                        <div className="">
                            <img
                                src={GalleryPageIMG1}
                                alt=""
                                className="h-[130px] w-[90px] mb-5"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div
                className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0 "
                style={{
                    backgroundImage: ` url(${contact_bg})`,
                    backgroundPosition: "left",
                    backgroundSize: "cover",
                    backgroundAttachment: "fixed",
                }}
            >
                <style>
                    {`
                    @keyframes scroll {
                        from {
                            transform: translateY(0);
                        }
                        to {
                            transform: translateY(-100%);
                        }
                    }

                    .scrolling-images {
                        animation: scroll 50s linear infinite;
                    }

                    .scrolling-images-opposite {
                        animation: scroll-opposite 50s linear infinite;
                    }

                    @keyframes scroll-opposite {
                        from {
                            transform: translateY(0);
                        }
                        to {
                            transform: translateY(100%);
                        }
                    }
                `}
                </style>
                <div className="md:w-3/4 sm:w-full px-6 md:px-0 flex flex-col-reverse md:flex-row">
                    <div className="min-h-[90vh] md:w-2/4 w-full p-6">
                        <h1 className="font-audiowide text-3xl pb-6">Contact Us</h1>
                        <p className="font-light leading-loose tracking-wider">
                            Got a project on your mind?
                            <br />
                            or
                            <br />
                            Looking for the opportunity to work at Alpine Architect?
                            <br />
                            Let’s discuss in detail.
                        </p>
                        <form className="contact-form mt-4">
                            <div className="form-group mb-7">
                                <input type="text" id="name" placeholder="Name" required />
                            </div>
                            <div className="form-group mb-7">
                                <input
                                    type="tel"
                                    id="phone"
                                    placeholder="Phone number"
                                    required
                                />
                            </div>
                            <div className="form-group mb-7">
                                <input type="email" id="email" placeholder="Email" required />
                            </div>
                            <div className="form-group mb-7">
                                <textarea
                                    id="message"
                                    placeholder="Message"
                                    required
                                ></textarea>
                            </div>
                            <div className="mt-5 m-auto lg:m-0">
                                <Button text={"Submit"} />
                            </div>
                        </form>
                    </div>
                    <div className="md:basis-1/2 hidden lg:block">
                        <div className="md:flex justify-center items-center w-full top-[0]">
                            <div className="md:w-3/4 sm:w-full flex flex-row h-[700px] top-[-40px]  gap -3 relative overflow-y-hidden overflow-x-visible no-scrollbar">
                                <div className="flex flex-col gap-[2%] mb-2 md:mb-5 absolute mt-[80px] scrolling-images w-[50%]">
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                </div>

                                <div className="flex flex-col gap-y-[2%] mb-2 md:mb-5 absolute right-[-7px] scrolling-images-opposite w-[50%] ">
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG1}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                    <div className="">
                                        <img
                                            src={GalleryPageIMG2}
                                            alt=""
                                            className="md:h-[300px] md:w-full mb-5"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}

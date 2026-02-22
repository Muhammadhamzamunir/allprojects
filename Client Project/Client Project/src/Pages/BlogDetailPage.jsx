import React,{useEffect} from 'react'
import hero from "../assets/images/hero.png"
import background_image from "../assets/images/blog-detail-bg.png"
import GalleryPageIMG5 from '../assets/images/GalleryPageIMG5.png';
import GalleryPageIMG6 from '../assets/images/GalleryPageIMG6.png';
import GalleryPageIMG7 from '../assets/images/GalleryPageIMG7.png';
import Blogs from '../Components/Blogs'
export default function BlogDetailPage() {
    const handleUpArrowClick = () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }
    useEffect(() => {
        handleUpArrowClick();
    })
    return (
        <>
            <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0">
                <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                    <p className='mb-2 text-amber-600 text-[#C1AE69]'>Home &gt; Blog list &gt; Blog detail</p>
                    <h1 className='font-audiowide text-[20px] md:text-3xl pb-3 uppercase'>Architectural Alchemy: Crafting Dreams into Concrete
                        Realities</h1>
                    <p className='font-light leading-loose tracking-wider'>
                        Explore the magic where visionary blueprints transform into awe-inspiring landscapes. Join us on a journey through the realms of design, innovation, and the fascinating stories behind the structures that shape our world.                </p>
                    <img src={hero} alt="" className='w-full lg:h-[500px] h-[180px] object-cover aspect-square' />


                    <div className='bg-cover' style={{ backgroundImage: ` url(${background_image})`, }}>
                        <h1 className='font-audiowide text-2xl uppercase pt-2 hidden lg:block'>
                            Interior design in architecture companies
                        </h1>
                        <p className='font-light leading-loose tracking-wider'>
                            Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                            Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                            Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants. Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                            Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                            Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants.<br />
                        </p>

                        <div className="flex flex-col lg:flex-row gap-y-8 ">
                            <div className='lg:w-[50%] w-full h-[213px]lg:h-[334px] lg:mr-3'>
                                <img src={hero} alt="" className='w-full h-full object-cover' />
                            </div>
                            <div className='lg:w-[50%] w-full h-[213px] lg:h-[334px] object-cover '>
                                <img src={hero} alt="" className='w-full h-full' />
                            </div>
                        </div>
                        <p className='font-light leading-loose tracking-wider '>
                            Hub Construction employs over 3 000 employees, the majority of whom are based on project sites. We embrace holistic development and support for employees with the aim of being a first-choice employer within our sectors.<br />
                            Through a unique combination of engineering, construction and design disciplines and expertise, Concor delivers world class infrastructure solutions to customers and stakeholders across a broad range of industry sectors<br /><br />
                        </p>
                        <p className='font-light leading-loose tracking-wider'>
                            Through a unique combination of engineering, construction and design disciplines and expertise, Concor delivers world class infrastructure solutions to customers and stakeholders across a broad range of  </p>
                        <div className='hidden lg:flex'>
                            <img src={GalleryPageIMG5} alt="" className='w-[32%] h-[571px] mr-3' />
                            <img src={GalleryPageIMG6} alt="" className='w-[32%] h-[571px] mr-3' />
                            <img src={GalleryPageIMG7} alt="" className='w-[32%] h-[571px] ' />

                        </div>

                        <h1 className='font-audiowide text-2xl uppercase pt-2 hidden lg:block'>
                            Interior design in architecture companies
                        </h1>
                        <p className='font-light leading-loose tracking-wider'>
                            Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                            Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                            Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants. Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                            Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                            Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants.<br />
                        </p>




                    </div>
                    <div className='pt-4'>
                        <Blogs />
                    </div>

                </div>
            </div>

        </>
    )
}

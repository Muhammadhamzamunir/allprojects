import Button from '../../../modules/atoms/button';
function Gallery({ gallery } = {}) {
  //professional-portfolios.
  return (
    <div className="grid gap-4 lg:grid-cols-2 relative">
      <div className="relative h-full min-h-[320px] overflow-hidden rounded-[14px]">
        <img
          src={gallery?.[0]}
          alt={gallery?.[0]?.toString()}
          className="h-full w-full object-cover"
          loading="lazy"
        />
      </div>
      <div className="">
        {gallery?.slice(1, 3).map((image, index) => (
          <div key={image || index} className="relative rounded-[14px] h-full w-full">
            <img
              src={image}
              alt={image?.toString()}
              className={`${image ? 'h-full w-full object-cover flex-1' : 'h-0 w-0 hidden'}`}
              loading="lazy"
            />
          </div>
        ))}
      </div>
      {gallery?.length > 3 && (
        <Button variant="secondary" size="sm" className=" absolute bottom-3 right-3 px-4 py-2">
          View all images
        </Button>
      )}
    </div>
  );
}

export default Gallery;

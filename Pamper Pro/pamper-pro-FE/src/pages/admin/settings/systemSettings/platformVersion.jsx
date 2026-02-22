import React from 'react';
import Button from '../../../../modules/atoms/button';

export default function PlatformVersionPage() {
  return (
    <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl max-w-full">
      <h1 className="text-2xl font-medium text-black mb-6 font-outfit">
        Platform Version & Updates
      </h1>

      <div className="rounded-2xl">
        <h2 className="text-[22px] font-medium text-[#1C1C1C] mb-4 font-outfit">
          Your Current Platform V1.0
        </h2>
        <p className="text-sm text-[#595959] leading-6 mb-6 font-outfit">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
          ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
          ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
          reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
        </p>
        <Button variant="outline" size="lg">
          Learn More
        </Button>
      </div>
    </div>
  );
}

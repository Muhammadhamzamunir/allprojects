import React from "react";

const Title = ({ text, className = "" }) => {
  return (
    <h1 className={`heading-title text-3xl! sm:text-4xl! lg:text-5xl! ${className}`}>
      {text}
    </h1>
  );
};

export default Title;

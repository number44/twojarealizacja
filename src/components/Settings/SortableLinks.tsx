// src/blocks/components/SortableLinks.tsx

import React, { CSSProperties, useEffect, useMemo, useState } from "react";
import { getHeaders } from "../../helpers/http";
import { Button, Modal, TextControl, ToggleControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";

// Define the Props interface with a generic key K
interface PropsI<T, K extends keyof T> {
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K; // The key to access the advert place ID
}
interface LinkI {
  text: string;
  url: string;
  newTab: boolean;
  order: number;
}
// The new generic constraint ensures that 'T' has a property at key 'K' that is a number.
// T must be an object, and the property at key K must be a number.
const SortableLinks = <T extends Record<K, LinkI[]>, K extends keyof T>({ attributes, setAttributes, AttributesKey }: PropsI<T, K>) => {
  const sortedLinks = useMemo(() => {
    const sortedByOrderBy = attributes[AttributesKey].sort((a, b) => {
      return a.order - b.order;
    });
    return sortedByOrderBy;
  }, [attributes[AttributesKey]]);
  const AddLink = () => {
    setAttributes({
      ...attributes,
      [AttributesKey]: [
        ...attributes[AttributesKey],
        { text: "Link", url: "#", newTab: false, order: attributes[AttributesKey].length + 1 },
      ],
    });
  };
  const moveUp = (link: LinkI) => {
    if (link.order === 1) return;
    const newLinks = attributes[AttributesKey].map((lnk) => {
      if (lnk.order === link.order) {
        return {
          ...lnk,
          order: link.order - 1,
        };
      }
      if (lnk.order === link.order - 1) {
        return {
          ...lnk,
          order: link.order,
        };
      }
      return lnk;
    });
    setAttributes({
      ...attributes,
      [AttributesKey]: [...newLinks],
    });
  };

  const moveDown = (link: LinkI) => {
    if (link.order === attributes[AttributesKey].length) return;
    const newLinks = attributes[AttributesKey].map((lnk) => {
      if (lnk.order === link.order) {
        return {
          ...lnk,
          order: link.order + 1,
        };
      }
      if (lnk.order === link.order + 1) {
        return {
          ...lnk,
          order: link.order,
        };
      }
      return lnk;
    });

    setAttributes({
      ...attributes,
      [AttributesKey]: [...newLinks],
    });
  };
  const deleteLink = (link: LinkI) => {
    const newLinks = attributes[AttributesKey].filter((lnk) => lnk.order !== link.order)
      .sort((a, b) => {
        return a.order - b.order;
      })
      .map((lnk, index) => {
        return {
          ...lnk,
          order: index + 1,
        };
      });

    setAttributes({
      ...attributes,
      [AttributesKey]: [...newLinks],
    });
  };
  if (!attributes[AttributesKey]) {
    return <div>Loading...</div>;
  }
  return (
    <div className="grid-1 gap-1 " style={styles}>
      {attributes[AttributesKey].map((link: LinkI, index: number) => (
        <LinkForm
          link={link}
          key={index}
          index={index}
          length={attributes[AttributesKey].length}
          deleteLink={deleteLink}
          moveUp={moveUp}
          moveDown={moveDown}
          attributes={attributes}
          setAttributes={setAttributes}
          AttributesKey={AttributesKey}
        />
      ))}
      <Button variant="secondary" onClick={AddLink}>
        Add Link
      </Button>
    </div>
  );
};

export default SortableLinks;

const styles: CSSProperties = {};

interface LinkFormI<T, K extends keyof T> {
  link: LinkI;
  index: number;
  length: number;
  deleteLink: (link: LinkI) => void;
  moveUp: (link: LinkI) => void;
  moveDown: (link: LinkI) => void;
  attributes: T;
  setAttributes: (attributes: T) => void;
  AttributesKey: K;
}

const LinkForm = <T extends Record<K, LinkI[]>, K extends keyof T>({
  link,
  index,
  length,
  deleteLink,
  moveUp,
  moveDown,
  attributes,
  setAttributes,
  AttributesKey,
}: LinkFormI<T, K>) => {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const closeModal = () => {
    setIsModalOpen(false);
  };
  const openModal = () => {
    setIsModalOpen(true);
  };
  const handleDelete = () => {
    if (!window.confirm("Are you sure you want to delete this link?")) {
      return;
    }
    deleteLink(link);
    closeModal();
  };
  return (
    <>
      <div className="grid px-1 py-1 gap-2 shadow">
        <div className="flex justify-between items-center">
          <div>
            <Button onClick={() => moveUp(link)} disabled={link.order === 1} icon={"arrow-up-alt"} />
            <Button onClick={() => moveDown(link)} disabled={link.order === length} icon={"arrow-down-alt"} />
          </div>
          {/* <Button icon={"edit"} onClick={() => deleteLink(link)} /> */}
          <Button icon={"trash"} onClick={handleDelete} />
        </div>
        <Button variant="secondary" onClick={openModal}>
          {__("Edit Link", "lesio-theme")}
        </Button>
      </div>
      {isModalOpen && (
        <Modal title={__("Edit Link", "lesio-theme")} onRequestClose={closeModal}>
          <div className="grid-1 gap-3">
            <TextControl
              value={link.text}
              label="Link Text"
              help="Link`s Text visible on site"
              onChange={(value) => {
                const newLinks = attributes[AttributesKey].map((lnk) => {
                  if (lnk.order === link.order) {
                    return {
                      ...lnk,
                      text: value,
                    };
                  }
                  return lnk;
                });
                setAttributes({
                  ...attributes,
                  [AttributesKey]: newLinks,
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
            <TextControl
              value={link.url}
              label={__("Link URL", "my-custom-block")}
              help={__("f.e `/about` or  `https://google.com`", "my-custom-block")}
              onChange={(value) => {
                const newLinks = attributes[AttributesKey].map((lnk) => {
                  if (lnk.order === link.order) {
                    return {
                      ...lnk,
                      url: value,
                    };
                  }
                  return lnk;
                });
                setAttributes({
                  ...attributes,
                  [AttributesKey]: newLinks,
                });
              }}
              __next40pxDefaultSize
              __nextHasNoMarginBottom
            />
            <ToggleControl
              label={__("Open Link in New Tab", "my-custom-block")}
              help={__("Enable to open the title link in a new browser tab.", "my-custom-block")}
              checked={link.newTab}
              onChange={(isChecked: boolean) => {
                const newLinks = attributes[AttributesKey].map((lnk) => {
                  if (lnk.order === link.order) {
                    return {
                      ...lnk,
                      newTab: isChecked,
                    };
                  }
                  return lnk;
                });
                setAttributes({
                  ...attributes,
                  [AttributesKey]: newLinks,
                });
              }}
              __nextHasNoMarginBottom
            />
          </div>
        </Modal>
      )}
    </>
  );
};
